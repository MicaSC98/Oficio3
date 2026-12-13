@echo off
cd /d "%~dp0"
set "PATH=C:\xampp\php;%PATH%"
echo Abri http://127.0.0.1:8765 en tu navegador. Para detener usa Ctrl+C.
php -d display_errors=0 -d upload_max_filesize=20M -d post_max_size=24M -S 127.0.0.1:8765 -t public
pause


