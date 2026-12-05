$ErrorActionPreference = 'Stop'
Set-Location (Split-Path -Parent $PSScriptRoot)
# Dependência só de testes; nunca usar PGlite como banco de produção.
& npm install --prefix .local-tools --no-save --ignore-scripts '@electric-sql/pglite@0.4.1'
if ($LASTEXITCODE -ne 0) { throw 'Falha ao instalar o PostgreSQL embarcado de testes.' }
& node tests/Integration/rls-embedded.mjs
if ($LASTEXITCODE -ne 0) { throw 'Os testes de isolamento falharam.' }
