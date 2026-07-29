@echo off
cd /d "%~dp0"
echo ========================================
echo Bilibili Link Generator Web
 echo ========================================
echo.
echo URL: http://127.0.0.1:8897
echo.
echo Keep this window open. Closing it will stop the web server.
echo.
php -S 127.0.0.1:8897 -t "%~dp0"
pause
