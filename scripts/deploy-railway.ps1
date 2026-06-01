# Deploy manual ke Railway dari Windows (PowerShell)
# Prasyarat: npm install -g @railway/cli
#
# Set environment sekali per sesi PowerShell:
#   $env:RAILWAY_TOKEN = "token-dari-railway-project-settings"
#   $env:RAILWAY_SERVICE_ID = "uuid-service-anda"
#
# Jalankan dari root project:
#   .\scripts\deploy-railway.ps1
#   .\scripts\deploy-railway.ps1 -SkipTests

param(
    [switch]$SkipTests
)

$ErrorActionPreference = "Stop"

$ProjectRoot = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
Set-Location $ProjectRoot

if (-not (Get-Command railway -ErrorAction SilentlyContinue)) {
    Write-Host "Railway CLI belum terpasang. Jalankan: npm install -g @railway/cli" -ForegroundColor Red
    exit 1
}

if (-not $env:RAILWAY_TOKEN) {
    Write-Host "Set RAILWAY_TOKEN (Project Token dari Railway Dashboard)" -ForegroundColor Red
    exit 1
}

if (-not $env:RAILWAY_SERVICE_ID) {
    Write-Host "Set RAILWAY_SERVICE_ID (Settings -> Service ID)" -ForegroundColor Red
    exit 1
}

if (-not $SkipTests) {
    Write-Host "Menjalankan test lokal..." -ForegroundColor Cyan

    $pestBin = Join-Path $ProjectRoot "vendor\bin\pest"
    $pestBat = Join-Path $ProjectRoot "vendor\bin\pest.bat"

    if (Test-Path $pestBat) {
        & $pestBat --compact
    } elseif (Test-Path $pestBin) {
        & php $pestBin --compact
    } else {
        Write-Host ""
        Write-Host "Pest belum terpasang (dev dependencies hilang)." -ForegroundColor Yellow
        Write-Host "Jalankan dulu:  composer install" -ForegroundColor Yellow
        Write-Host "Lalu ulangi deploy, atau lewati test:  .\scripts\deploy-railway.ps1 -SkipTests" -ForegroundColor Yellow
        Write-Host ""
        exit 1
    }

    if ($LASTEXITCODE -ne 0) {
        Write-Host "Test gagal. Deploy dibatalkan." -ForegroundColor Red
        exit $LASTEXITCODE
    }
} else {
    Write-Host "Test dilewati (-SkipTests)." -ForegroundColor Yellow
}

Write-Host "Deploy ke Railway..." -ForegroundColor Cyan
railway up --service $env:RAILWAY_SERVICE_ID --detach

Write-Host "Deploy terkirim. Cek status di Railway Dashboard." -ForegroundColor Green
