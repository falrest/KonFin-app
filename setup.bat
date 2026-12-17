@echo off
echo === KonveksiFin Setup ===
where composer >nul 2>&1
if errorlevel 1 (
  echo ERROR: Composer belum terinstall.
  echo Download: https://getcomposer.org/download/
  pause
  exit /b 1
)
where php >nul 2>&1
if errorlevel 1 (
  echo ERROR: PHP belum terinstall / tidak di PATH.
  pause
  exit /b 1
)
if not exist .env copy .env.example .env
echo [1/5] composer install...
call composer install
if errorlevel 1 goto :err
echo [2/5] key:generate...
php artisan key:generate
echo [3/5] buat database.sqlite...
if not exist database\database.sqlite type nul > database\database.sqlite
echo [4/5] migrate + seed...
php artisan migrate --force
if errorlevel 1 goto :err
php artisan db:seed --force
if errorlevel 1 goto :err
echo [5/5] selesai.
echo.
echo Jalankan: php artisan serve
echo Lalu buka: http://127.0.0.1:8000/login
echo Lihat README.md untuk akun demo.
echo.
pause
exit /b 0
:err
echo GAGAL. Periksa error di atas.
pause
exit /b 1
