param(
    [string]$MySqlDump = "C:\xampp\mysql\bin\mysqldump.exe",
    [string]$Database = "db_pacific_jaya",
    [string]$DbUser = "root",
    [string]$DbPassword = "",
    [string]$BackupDir = "D:\Projects\pacific_jaya\backups",
    [int]$RetentionDays = 30
)

$ErrorActionPreference = "Stop"

if (-not (Test-Path $MySqlDump)) {
    Write-Error "mysqldump.exe tidak ditemukan pada path: $MySqlDump"
    exit 1
}

if (-not (Test-Path $BackupDir)) {
    New-Item -ItemType Directory -Path $BackupDir -Force | Out-Null
}

$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$outFile = Join-Path $BackupDir "${Database}_${timestamp}.sql"

$argsList = @(
    "--user=$DbUser",
    "--single-transaction",
    "--triggers",
    "--routines",
    "--events",
    "--databases", $Database,
    "--result-file=$outFile"
)

if ($DbPassword -ne "") {
    $argsList = @("--password=$DbPassword") + $argsList
}

Write-Host "[$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')] Memulai backup $Database ke $outFile ..."
& $MySqlDump @argsList
if ($LASTEXITCODE -ne 0) {
    Write-Error "mysqldump gagal dengan kode keluar $LASTEXITCODE"
    exit $LASTEXITCODE
}

$size = (Get-Item $outFile).Length
if ($size -lt 1024) {
    Write-Error "File backup terlalu kecil ($size bytes), periksa integritas database!"
    exit 1
}

Write-Host "Backup selesai: $outFile ($size bytes)"

# Retensi teknis file backup 30 hari (data transaksi historis di DB tidak pernah dihapus)
$cutoff = (Get-Date).AddDays(-$RetentionDays)
$expired = Get-ChildItem -Path $BackupDir -Filter "${Database}_*.sql" | Where-Object { $_.LastWriteTime -lt $cutoff }
foreach ($f in $expired) {
    Remove-Item $f.FullName -Force
    Write-Host "Menghapus file backup kedaluwarsa (> $RetentionDays hari): $($f.Name)"
}
