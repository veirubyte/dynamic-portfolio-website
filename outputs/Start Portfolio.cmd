@echo off
setlocal
cd /d "%~dp0"
if exist "%~dp0..\work\running\imported" if exist "%~dp0..\work\running\local.key" set "PORTFOLIO_LOCAL=%~dp0..\work\running"
title Mayon Portfolio - Local Server
if not exist "C:\xampp\php\php.exe" (
  echo XAMPP PHP is required at C:\xampp. See README.txt for manual setup.
  pause
  exit /b 1
)
"C:\xampp\php\php.exe" "%~dp0launch.php"
if errorlevel 1 pause

