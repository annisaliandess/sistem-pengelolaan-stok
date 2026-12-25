param(
    [string]$MySqlExe = "C:\xampp\mysql\bin\mysql.exe",
    [string]$BackupDir = "D:\Projects\pacific_jaya\backups",
    [string]$SqlFile = "",
    [string]$DbUser = "root",
    [string]$DbPassword = ""
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $MySqlExe)) {
    Write-Error "mysql.exe tidak ditemukan pada path: $MySqlExe"
    exit 1
}

if ($SqlFile -eq "") {
    $latest = Get-ChildItem -Path $BackupDir -Filter "db_pacific_jaya_*.sql" -ErrorAction SilentlyContinue |
        Sort-Object LastWriteTime -Descending |
        Select-Object -First 1
    if ($null -eq $latest) {
        Write-Error "Tidak ada file backup di $BackupDir. Jalankan backup_harian.ps1 terlebih dahulu."
        exit 1
    }
    $SqlFile = $latest.FullName
}

$testDb = "db_pacific_jaya_test_restore"
$tempSql = Join-Path $env:TEMP "restore_uji_temp.sql"

Write-Host "Menguji restore dari: $SqlFile ke database sementara $testDb ..."
$content = Get-Content -Path $SqlFile -Raw -Encoding UTF8
$content = $content -replace '(?i)`db_pacific_jaya`', "``$testDb``"
$content = $content -replace '(?i)\bdb_pacific_jaya\b(?!_test_restore)', $testDb
Set-Content -Path $tempSql -Value $content -Encoding UTF8

$authArgs = @("-u", $DbUser)
if ($DbPassword -ne "") {
    $authArgs += "-p$DbPassword"
}

& $MySqlExe @authArgs -e "DROP DATABASE IF EXISTS ``$testDb``; CREATE DATABASE ``$testDb``;"
Get-Content -Path $tempSql -Raw | & $MySqlExe @authArgs $testDb
if ($LASTEXITCODE -ne 0) {
    Write-Error "Uji restore gagal dengan kode keluar $LASTEXITCODE"
    exit $LASTEXITCODE
}

$checkSql = @"
SELECT
  (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$testDb' AND TABLE_TYPE='BASE TABLE') AS total_tabel,
  (SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$testDb' AND TABLE_TYPE='VIEW') AS total_view,
  (SELECT COUNT(*) FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA='$testDb') AS total_trigger;
"@

Write-Host "Hasil verifikasi objek database hasil restore:"
& $MySqlExe @authArgs -e $checkSql

& $MySqlExe @authArgs -e "DROP DATABASE IF EXISTS ``$testDb``;"
Remove-Item $tempSql -Force -ErrorAction SilentlyContinue
Write-Host "Uji restore selesai dan database uji sementara telah dibersihkan."
