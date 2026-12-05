param([int]$Port = 8018)
$ErrorActionPreference = 'Stop'
Set-Location (Split-Path -Parent $PSScriptRoot)
Write-Host "IEP — prévia local: http://127.0.0.1:$Port"
Write-Host 'Painel de testes: /preview/painel. Ctrl+C para encerrar.'
& php -S "127.0.0.1:$Port" -t public scripts/preview-router.php
