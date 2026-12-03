# Vulnerability scanning de imágenes propias (Trivy)
# Requisito Proyecto 3: Vulnerability scanning
#
# Prerrequisito: Trivy instalado
#   winget install AquaSecurity.Trivy
#   o: choco install trivy
#
# Uso (desde carpeta Sistema):
#   .\docker\scripts\scan.ps1
#   .\docker\scripts\scan.ps1 -FailOn HIGH

param(
    [ValidateSet("CRITICAL", "HIGH", "MEDIUM", "LOW", "UNKNOWN")]
    [string]$FailOn = "CRITICAL",
    [string]$Severity = "CRITICAL,HIGH,MEDIUM"
)

$ErrorActionPreference = "Stop"

$images = @(
    "nexaenergi-orchestrator:local",
    "nexaenergi-web:local",
    "nexaenergi-tools:local",
    "nexaenergi-api-mocks:local",
    "nexaenergi-logging:local"
)

if (-not (Get-Command trivy -ErrorAction SilentlyContinue)) {
    Write-Host "Trivy no está instalado. Instálalo con: winget install AquaSecurity.Trivy" -ForegroundColor Yellow
    Write-Host "Luego vuelve a ejecutar este script." -ForegroundColor Yellow
    exit 1
}

$failed = $false
$reportDir = Join-Path $PSScriptRoot "..\..\storage\docker-scan"
New-Item -ItemType Directory -Force -Path $reportDir | Out-Null

foreach ($img in $images) {
    Write-Host "`n=== Scanning $img ===" -ForegroundColor Cyan
    $exists = docker image inspect $img 2>$null
    if (-not $exists) {
        Write-Host "Imagen no encontrada (construye primero con docker compose build): $img" -ForegroundColor Yellow
        continue
    }

    $safeName = ($img -replace "[:/]", "_")
    $outJson = Join-Path $reportDir "$safeName.json"
    $outTxt = Join-Path $reportDir "$safeName.txt"

    trivy image --severity $Severity --format table --output $outTxt $img
    trivy image --severity $Severity --format json --output $outJson $img

    trivy image --severity $FailOn --exit-code 1 --quiet $img
    if ($LASTEXITCODE -ne 0) {
        Write-Host "FAIL: $img tiene vulnerabilidades >= $FailOn" -ForegroundColor Red
        $failed = $true
    } else {
        Write-Host "OK: $img sin hallazgos >= $FailOn" -ForegroundColor Green
    }
}

Write-Host "`nReportes en: $reportDir" -ForegroundColor Cyan
if ($failed) { exit 1 }
exit 0
