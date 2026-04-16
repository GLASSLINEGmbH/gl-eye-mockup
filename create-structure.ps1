# Clean Architecture Basic Scaffolding Script
# Creates ONLY the base structure without any modules

Write-Host "Creating Clean Architecture basic scaffolding..." -ForegroundColor Green

$basePath = $PSScriptRoot

# Basic four-layer structure
$directories = @(
    # Domain Layer - Base
    "src/Domain/Shared/Contracts",
    "src/Domain/Shared/Enums",
    "src/Domain/Shared/Traits",
    "src/Domain/Shared/ValueObjects",

    # Application Layer - Base
    "src/Application/Bus/Contracts",
    "src/Application/Providers",

    # Infrastructure Layer - Base
    "src/Infrastructure/Providers",

    # Presentation Layer - Base
    "src/Presentation",

    # Frontend - Shared only
    "resources/js/shared/components/ui",
    "resources/js/shared/composables",
    "resources/js/shared/layouts",
    "resources/js/shared/lib",
    "resources/js/shared/types",
    "resources/js/shared/constants",
    "resources/js/actions",

    # Laravel standard (minimal)
    "app/Providers",
    "bootstrap",
    "config",
    "database/migrations",
    "database/seeders",
    "database/factories",
    "public",
    "routes",
    "storage/app",
    "storage/framework/cache",
    "storage/framework/sessions",
    "storage/framework/views",
    "storage/logs",
    "tests/Unit",
    "tests/Feature"
)

# Create all directories
foreach ($dir in $directories) {
    $fullPath = Join-Path $basePath $dir
    if (-not (Test-Path $fullPath)) {
        New-Item -ItemType Directory -Path $fullPath -Force | Out-Null
        Write-Host "Created: $dir" -ForegroundColor Cyan
    }
}

Write-Host "`nFolder structure created successfully!" -ForegroundColor Green
Write-Host "`nStructure created:" -ForegroundColor Yellow
Write-Host "  - src/Domain/Shared/" -ForegroundColor White
Write-Host "  - src/Application/" -ForegroundColor White
Write-Host "  - src/Infrastructure/" -ForegroundColor White
Write-Host "  - src/Presentation/" -ForegroundColor White
Write-Host "  - resources/js/shared/" -ForegroundColor White
Write-Host "`nModules will be added as you implement them." -ForegroundColor Gray
