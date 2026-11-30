@echo off
REM === Setup CI4_Project_NIM (Windows) - jalankan DI DALAM folder ini ===
REM Prasyarat: PHP 8.1+ (intl & mbstring aktif), Composer, internet

echo [1/3] Mengunduh framework CodeIgniter 4...
call composer create-project codeigniter4/appstarter _tmp --no-interaction
if errorlevel 1 ( echo Gagal download CI4. Cek Composer/internet. & pause & exit /b 1 )

REM salin framework ke folder ini, TANPA menimpa file buatan kita
robocopy _tmp . /E /XC /XN /XO /NFL /NDL /NJH /NJS >nul
rmdir /S /Q _tmp

echo [2/3] Mengunduh AdminLTE 3.2.0...
powershell -NoProfile -Command ^
 "Invoke-WebRequest https://github.com/ColorlibHQ/AdminLTE/archive/refs/tags/v3.2.0.zip -OutFile adminlte.zip; ^
  Expand-Archive adminlte.zip -DestinationPath _adminlte -Force; ^
  $src='_adminlte\AdminLTE-3.2.0'; $dst='public\assets'; ^
  New-Item -ItemType Directory -Force $dst\vendor | Out-Null; ^
  Copy-Item $src\dist\css $dst\css -Recurse -Force; ^
  Copy-Item $src\dist\js  $dst\js  -Recurse -Force; ^
  Copy-Item $src\dist\img $dst\img -Recurse -Force; ^
  foreach($p in 'jquery','bootstrap','fontawesome-free'){ Copy-Item $src\plugins\$p $dst\vendor\$p -Recurse -Force }; ^
  Remove-Item adminlte.zip,_adminlte -Recurse -Force"

echo [3/3] Selesai!
echo Jalankan: php spark serve
echo Lalu buka http://localhost:8080/ dan http://localhost:8080/profil
pause
