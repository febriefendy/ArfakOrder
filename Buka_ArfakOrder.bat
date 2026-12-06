@echo off
title Membuka ArfakOrder...
setlocal

set "XAMPP_DIR=C:\xampp"
set "NEED_WAIT=0"

:: 1. Cek apakah Apache (httpd.exe) sudah berjalan
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I "httpd.exe" >NUL
if errorlevel 1 (
    if exist "%XAMPP_DIR%\apache_start.bat" (
        echo [INFO] Menyalakan Apache di background...
        powershell -NoProfile -WindowStyle Hidden -Command "Start-Process -FilePath '%XAMPP_DIR%\apache_start.bat' -WorkingDirectory '%XAMPP_DIR%' -WindowStyle Hidden"
        set "NEED_WAIT=1"
    ) else (
        echo [PERINGATAN] File %XAMPP_DIR%\apache_start.bat tidak ditemukan.
    )
) else (
    echo [OK] Apache sudah berjalan.
)

:: 2. Cek apakah MySQL (mysqld.exe) sudah berjalan
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if errorlevel 1 (
    if exist "%XAMPP_DIR%\mysql_start.bat" (
        echo [INFO] Menyalakan MySQL di background...
        powershell -NoProfile -WindowStyle Hidden -Command "Start-Process -FilePath '%XAMPP_DIR%\mysql_start.bat' -WorkingDirectory '%XAMPP_DIR%' -WindowStyle Hidden"
        set "NEED_WAIT=1"
    ) else (
        echo [PERINGATAN] File %XAMPP_DIR%\mysql_start.bat tidak ditemukan.
    )
) else (
    echo [OK] MySQL sudah berjalan.
)

:: 3. Tunggu 3 detik jika ada service yang baru dinyalakan
if "%NEED_WAIT%"=="1" (
    echo [INFO] Menunggu service siap...
    timeout /t 3 /nobreak >nul
)

:: 4. Buka browser langsung ke http://localhost/ArfakOrder
echo [OK] Membuka ArfakOrder di browser...
start "" "http://localhost/ArfakOrder"
exit /b 0
