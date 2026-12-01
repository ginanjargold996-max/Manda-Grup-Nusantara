@echo off
setlocal
title Server Lokal - Manda Grup Nusantara
cd /d "%~dp0"

set "PHP_BIN=php"
where php >nul 2>&1
if errorlevel 1 (
  for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP.PHP.*") do (
    if exist "%%D\php.exe" set "PHP_BIN=%%D\php.exe"
  )
)

echo ==========================================================
echo   Manda Grup Nusantara - Server Lokal PHP
echo   Alamat Website : http://localhost:8000
echo   Login / Daftar : http://localhost:8000/auth.php
echo   Setup Admin    : http://localhost:8000/setup_admin.php
echo   Tekan Ctrl + C untuk menghentikan server.
echo ==========================================================
echo.

start "" /b cmd /c "timeout /t 2 /nobreak >nul && start http://localhost:8000"
"%PHP_BIN%" -d upload_max_filesize=10M -d post_max_size=40M -S localhost:8000
if errorlevel 1 (
  echo.
  echo [GAGAL] PHP tidak ditemukan atau port 8000 sedang dipakai.
  pause
)
