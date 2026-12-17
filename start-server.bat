@echo off
rem Starts the website on http://localhost:8000 (needs MySQL running in XAMPP).
rem dev-router.php compresses files and adds cache headers, like a real web host, so local speed tests are realistic.
cd /d "%~dp0"
C:\xampp\php\php.exe -S localhost:8000 dev-router.php
