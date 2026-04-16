#!/bin/bash

# Deployment Script: Region & Workspace Logic Updates
# Run this script on production after deploying the code changes.

echo "🚀 Starting Region & Customer Cleanup Deployment..."

# 1. Clear caches to ensure new commands are discovered
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan route:clear

# 2. Ensure all International Countries have a "Whole Country" Region
# This is required before we can assign international addresses to regions.
echo "🌍 1/7 Ensuring International Regions exist..."
php artisan system:ensure-international-regions

# 3. Fix Region Assignments (Link Addresses -> Regions)
# This audits all Customer Addresses and Leads and assigns the correct Region ID
# based on the new centralized logic (PLZ for DE, Country-wide for others).
echo "🗺️  2/7 Fixing Region Assignments..."
php artisan system:fix-regions

# 4. Fix Workspace Assignments (Link Customers -> Workspaces)
# This moves customers to their correct workspace based on their Default Address.
# e.g. Moves Swiss addresses from 'Deutschland' -> 'Switzerland'.
# --force: Skips confirmation
# --delete-duplicates: Automatically handles duplicates if the customer exists in both workspaces.
echo "🏢 3/7 Fixing Workspace Assignments..."
php artisan system:fix-workspaces --force --delete-duplicates

# 5. Import SalesViewer Data
# Fetches recent data (SalesViewer IDs, Phone, Email) to enrich leads before merging
echo "📥 4/7 Importing SalesViewer Data..."
# Using date range from 2025-01-01 to ensure we catch all historical data for backfill and deduplication
php artisan leads:import-salesviewer --from=2025-01-01
# Ensure queue runs to process the imports if not running
php artisan queue:work --stop-when-empty

# 6. Merge Duplicate Leads
# Merges Lead Companies that are potential duplicates based on name/city/zip
echo "🔄 5/7 Merging Duplicate Lead Companies..."
# Increased limit to ensure all duplicates are processed
php artisan leads:merge-duplicates --confirm --limit=100000

# 7. Geocode All Leads
# updates the geo-coordinates for all leads so they appear on the map
echo "📍 6/7 Geocoding All Leads..."
php artisan leads:geocode --force

# 8. Backfill Map Shapes
# Ensures visits are correctly represented by Hexagons (Internal) or Triangles (External)
echo "💎 7/7 Backfilling Map Shapes..."
php artisan maps:backfill-shapes

echo "✅ Deployment Data Fixes Complete!"
