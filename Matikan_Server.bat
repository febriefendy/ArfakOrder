@echo off
title Mematikan Server ArfakOrder...
setlocal

set "XAMPP_DIR=C:\xampp"
echo ===================================================
echo     MEMATIKAN SERVER APACHE & MYSQL (ARFAKORDER)
echo ===================================================
echo.

:: 1. Hentikan Apache (httpd.exe) jika sedang berjalan
tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I "httpd.exe" >NUL
if not errorlevel 1 (
    echo [INFO] Menghentikan Apache...
    if exist "%XAMPP_DIR%\apache_stop.bat" (
        powershell -NoProfile -WindowStyle Hidden -Command "Start-Process -FilePath '%XAMPP_DIR%\apache_stop.bat' -WorkingDirectory '%XAMPP_DIR%' -WindowStyle Hidden -Wait"
    )
    tasklist /FI "IMAGENAME eq httpd.exe" 2>NUL | find /I "httpd.exe" >NUL
    if not errorlevel 1 (
        taskkill /F /IM httpd.exe >nul 2>&1
    )
    echo [OK] Apache berhasil dimatikan.
) else (
    echo [INFO] Apache memang sedang tidak berjalan.
)

:: 2. Hentikan MySQL (mysqld.exe) secara aman jika sedang berjalan
tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
if not errorlevel 1 (
    echo [INFO] Menghentikan MySQL secara aman...
    if exist "%XAMPP_DIR%\mysql_stop.bat" (
        powershell -NoProfile -WindowStyle Hidden -Command "Start-Process -FilePath '%XAMPP_DIR%\mysql_stop.bat' -WorkingDirectory '%XAMPP_DIR%' -WindowStyle Hidden -Wait"
    )
    timeout /t 2 /nobreak >nul
    tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I "mysqld.exe" >NUL
    if not errorlevel 1 (
        taskkill /F /IM mysqld.exe >nul 2>&1
    )
    echo [OK] MySQL berhasil dimatikan.
) else (
    echo [INFO] MySQL memang sedang tidak berjalan.
)

echo.
echo Selesai. Jendela ini akan tertutup otomatis...
timeout /t 2 /nobreak >nul
exit /b 0
