$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (!(Test-Path 'site/spark')) {
 composer create-project codeigniter4/appstarter site --no-interaction
 if ($LASTEXITCODE -ne 0) { throw 'Composer gagal.' }
}
Copy-Item app/* site/app -Recurse -Force
Copy-Item public/* site/public -Recurse -Force
$utf8 = [System.Text.UTF8Encoding]::new($false)
$r = 'site/app/Config/Routes.php'
$c = Get-Content $r -Raw
if ($c -notmatch 'AuthController::login') {
 $c = $c -replace '(?m)^\s*\$routes->get\(''/'',\s*''Home::index''\);\s*',''
 [IO.File]::WriteAllText((Join-Path $PWD $r),$c+"`n"+((Get-Content routes-shopease.php | Select-Object -Skip 1)-join "`n"),$utf8)
}
$f='site/app/Config/Filters.php'
$c=Get-Content $f -Raw
if ($c -notmatch "'auth'\s*=>") {
 $c=$c -replace '(\$aliases\s*=\s*\[)', ('$1' + "`n        'auth' => \App\Filters\AuthFilter::class,`n        'guest' => \App\Filters\GuestFilter::class,")
}
$c=$c -replace "(?m)^\s*//\s*'csrf',", "            'csrf',"
[IO.File]::WriteAllText((Join-Path $PWD $f),$c,$utf8)
if (!(Test-Path 'site/.env')) { Copy-Item .env.example site/.env }
Write-Host 'Setup selesai. Buat database SQL Server, periksa site/.env, lalu jalankan migration dan seeder.'
