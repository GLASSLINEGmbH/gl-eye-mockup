#!/bin/bash
set -e

# Check if merged file already exists
if [ -f "/nominatim/data.osm.pbf" ]; then
    echo "Merged PBF file already exists. Skipping download and merge."
    export PBF_PATH="/nominatim/data.osm.pbf"
    unset PBF_URL
    exec /app/start.sh
fi

# Install osmium-tool to merge PBF files
echo "Installing osmium-tool..."
apt-get update && apt-get install -y osmium-tool curl

# Use a persistent directory for downloads (inside the volume)
mkdir -p /var/lib/postgresql/14/main/pbf_downloads
cd /var/lib/postgresql/14/main/pbf_downloads

# Check for PBF_URL env var
if [ -n "$PBF_URL" ]; then
    echo "Using PBF_URL from environment: $PBF_URL"
    URLS=("$PBF_URL")
else
    # Default list
    URLS=(
        "https://download.geofabrik.de/europe/austria-latest.osm.pbf"
    )
fi

# Download to the target location directly
filename=$(basename "${URLS[0]}")
download_path="/var/lib/postgresql/14/main/pbf_downloads/$filename"

# Skip download if file already exists in download location
if [ -f "$download_path" ] && [ -s "$download_path" ]; then
    echo "$filename already exists in download cache. Skipping download."
else
    echo "Downloading $filename..."
    
    # Retry up to 10 times for large files
    max_retries=10
    count=0
    success=false

    while [ $count -lt $max_retries ]; do
        if curl -L -C - --fail-with-body --retry 5 --retry-delay 5 --retry-max-time 300 -o "$download_path" "${URLS[0]}"; then
            echo "Download of $filename successful."
            success=true
            break
        else
            echo "Download failed. Retrying ($((count+1))/$max_retries) in 10s..."
            count=$((count+1))
            sleep 10
        fi
    done

    if [ "$success" = false ]; then
        echo "Failed to download $filename after $max_retries attempts. Aborting."
        exit 1
    fi
fi

# Move/copy the downloaded file to the expected Nominatim location
echo "Moving $filename to /nominatim/data.osm.pbf..."
cp "$download_path" /nominatim/data.osm.pbf

echo "Download complete! Starting Nominatim..."

# Ensure permissions (chmod 666 so any user can read it)
chmod 666 /nominatim/data.osm.pbf

# Point Nominatim to our local file
export PBF_PATH="/nominatim/data.osm.pbf"
# Unset URL so it doesn't try to download again
unset PBF_URL

echo "Debug: PBF_PATH is set to $PBF_PATH"

# Run original init script
exec /app/start.sh
