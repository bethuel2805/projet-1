@echo off
cls
echo.
echo ========================================
echo   SITE COSMETIQUES ELEGANCE
echo ========================================
echo.
echo Nettoyage des caches...
call php artisan config:clear >nul 2>&1
call php artisan route:clear >nul 2>&1
call php artisan view:clear >nul 2>&1
call composer dump-autoload >nul 2>&1
echo.
echo ========================================
echo   SERVEUR DEMARRE !
echo   Ouvrez : http://localhost:8000
echo ========================================
echo.
echo Appuyez sur Ctrl+C pour arreter
echo.
php artisan serve

