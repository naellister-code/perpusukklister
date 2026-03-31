@echo off
echo ========================================
echo Installing Laravel DomPDF Package
echo ========================================
echo.

composer require barryvdh/laravel-dompdf

echo.
echo ========================================
echo Clearing Cache
echo ========================================
echo.

php artisan config:clear
php artisan cache:clear

echo.
echo ========================================
echo Installation Complete!
echo ========================================
echo.
echo You can now generate PDF reports.
echo.
pause
