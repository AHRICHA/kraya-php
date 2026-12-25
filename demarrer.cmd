@echo off
setlocal
cd /d "%~dp0"
set "PHP_EXE=%~dp0..\..\work\php\php.exe"
if not exist "%PHP_EXE%" set "PHP_EXE=php"
echo Kraya - http://127.0.0.1:8070/
echo Gardez cette fenetre ouverte. Pour arreter le serveur, utilisez Ctrl+C.
"%PHP_EXE%" -S 127.0.0.1:8070 -t public
if errorlevel 1 pause
