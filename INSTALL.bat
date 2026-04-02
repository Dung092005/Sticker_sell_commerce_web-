@echo off
echo ========================================
echo   Sticker Shop - Installation Script
echo ========================================
echo.

REM Check if XAMPP is installed
if exist "C:\xampp\htdocs" (
    echo [OK] XAMPP found at C:\xampp
) else (
    echo [ERROR] XAMPP not found!
    echo Please install XAMPP from: https://www.apachefriends.org/download.html
    pause
    exit /b 1
)

echo.
echo Copying project to XAMPP htdocs...
xcopy /E /I /Y "%~dp0*" "C:\xampp\htdocs\sell_sticker\"

echo.
echo ========================================
echo   Installation Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Open XAMPP Control Panel
echo 2. Start Apache and MySQL
echo 3. Open http://localhost/phpmyadmin
echo 4. Click "Import" and select: C:\xampp\htdocs\sell_sticker\setup.sql
echo 5. Visit: http://localhost/sell_sticker
echo.
echo Admin login: admin / admin123
echo.
pause
