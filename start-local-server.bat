@echo off
title Nihongo Manabu - Local Server (Port 8081)
echo ========================================================
echo   NIHONGO MANABU - SERVER JARINGAN LOKAL (PORT 8081)
echo ========================================================
echo.
echo Alamat IPv4 Laptop Anda saat ini:
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /i "IPv4"') do (
    for /f "tokens=1" %%b in ("%%a") do echo   http://%%b:8081
)
echo.
echo Masukkan URL di atas pada aplikasi HP Android Anda.
echo Menjalankan CodeIgniter 4 di http://0.0.0.0:8081 ...
echo (Tekan Ctrl+C untuk menghentikan server)
echo ========================================================
echo.
cd /d "%~dp0"
php spark serve --host 0.0.0.0 --port 8081
pause
