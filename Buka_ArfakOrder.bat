@echo off
title Membuka ArfakOrder...
echo ===================================================
echo     MEMBUKA SISTEM ARFAKORDER - UMKM ARFAK CRAFT
echo ===================================================
echo.

:: Periksa port 80 (Apache XAMPP)
netstat -ano | findstr ":80 " | findstr "LISTENING" >nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Web server Apache terdeteksi aktif.
    start http://localhost/ArfakOrder/
    exit
)

:: Periksa port 8000
netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul
if %ERRORLEVEL% EQU 0 (
    echo [OK] Server port 8000 aktif.
    start http://127.0.0.1:8000/
    exit
)

:: Jika belum ada server berjalan, jalankan PHP built-in server
echo [INFO] Menyalakan PHP Server lokal di background...
if exist "C:\xampp\php\php.exe" (
    start "" /B "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t "%~dp0"
    timeout /t 2 /nobreak >nul
    start http://127.0.0.1:8000/
    exit
) else (
    echo [PERINGATAN] Silakan nyalakan Apache dan MySQL melalui XAMPP Control Panel.
    start http://localhost/ArfakOrder/
    pause
)
