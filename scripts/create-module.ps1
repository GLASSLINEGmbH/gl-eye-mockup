# Module Creation Script
# Creates the complete folder structure for a new module

param(
    [Parameter(Mandatory=$true)]
    [string]$ModuleName
)

Write-Host "Creating module: $ModuleName" -ForegroundColor Green

$basePath = $PSScriptRoot | Split-Path

# Backend structure
$backendDirs = @(
    # Domain Layer
    "src/Domain/$ModuleName/Entities",
    "src/Domain/$ModuleName/ValueObjects",
    "src/Domain/$ModuleName/Enums",
    "src/Domain/$ModuleName/Events",
    "src/Domain/$ModuleName/Exceptions",
    "src/Domain/$ModuleName/Observers",
    "src/Domain/$ModuleName/Factories",
    "src/Domain/$ModuleName/Policies",
    "src/Domain/$ModuleName/Repositories",
    "src/Domain/$ModuleName/Seeders",
    "src/Domain/$ModuleName/Services",
    
    # Application Layer
    "src/Application/$ModuleName/Commands",
    "src/Application/$ModuleName/CommandHandlers",
    "src/Application/$ModuleName/Queries",
    "src/Application/$ModuleName/QueryHandlers",
    "src/Application/$ModuleName/Services",
    "src/Application/$ModuleName/Data",
    "src/Application/$ModuleName/Contracts",
    
    # Infrastructure Layer
    "src/Infrastructure/$ModuleName/Repositories",
    "src/Infrastructure/$ModuleName/Jobs",
    "src/Infrastructure/$ModuleName/Notifications",
    "src/Infrastructure/$ModuleName/Services",
    "src/Infrastructure/$ModuleName/Listeners",
    
    # Presentation Layer
    "src/Presentation/${ModuleName}Management/Controllers",
    "src/Presentation/${ModuleName}Management/Requests",
    "src/Presentation/${ModuleName}Management/Resources",
    "src/Presentation/${ModuleName}Management/Middlewares",
    "src/Presentation/${ModuleName}Management/routes"
)

# Frontend structure
$frontendDirs = @(
    "resources/js/$ModuleName/Pages",
    "resources/js/$ModuleName/Components",
    "resources/js/$ModuleName/Composables",
    "resources/js/$ModuleName/Types"
)

# Create all directories
$allDirs = $backendDirs + $frontendDirs

foreach ($dir in $allDirs) {
    $fullPath = Join-Path $basePath $dir
    if (-not (Test-Path $fullPath)) {
        New-Item -ItemType Directory -Path $fullPath -Force | Out-Null
        Write-Host "Created: $dir" -ForegroundColor Cyan
    } else {
        Write-Host "Exists: $dir" -ForegroundColor Gray
    }
}

# Create .gitkeep files
foreach ($dir in $allDirs) {
    $fullPath = Join-Path $basePath $dir
    $gitkeepPath = Join-Path $fullPath ".gitkeep"
    if (-not (Test-Path $gitkeepPath)) {
        New-Item -ItemType File -Path $gitkeepPath -Force | Out-Null
    }
}

Write-Host "`nModule '$ModuleName' structure created successfully!" -ForegroundColor Green
Write-Host "`nNext steps:" -ForegroundColor Yellow
Write-Host "1. Follow the /add-module workflow" -ForegroundColor White
Write-Host "2. Start with Domain layer (Entities, Value Objects)" -ForegroundColor White
Write-Host "3. Implement Application layer (Commands, Services)" -ForegroundColor White
Write-Host "4. Implement Infrastructure layer (Models, Repositories)" -ForegroundColor White
Write-Host "5. Implement Presentation layer (Controllers, Requests)" -ForegroundColor White
Write-Host "6. Create frontend (Pages, Components)" -ForegroundColor White
Write-Host "7. Write tests" -ForegroundColor White
