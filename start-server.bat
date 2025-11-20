@echo off
echo ========================================
echo   Site de Cosmetiques - Demarrage
echo ========================================
echo.
echo Nettoyage des caches...
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo.
echo Regeneration de l'autoloader...
composer dump-autoload
echo.
echo Demarrage du serveur Laravel...
echo.
echo ========================================
echo   Serveur demarre sur:
echo   http://localhost:8000
echo ========================================
echo.
echo Appuyez sur Ctrl+C pour arreter
echo.
php artisan serve

