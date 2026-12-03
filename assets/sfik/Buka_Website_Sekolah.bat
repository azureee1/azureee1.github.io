@echo off
title Server Website SMK Bangun Nusa Bangsa
echo Menjalankan server website SMK Bangun Nusa Bangsa...
echo Jangan tutup jendela ini selama website digunakan.
echo.
start "" http://127.0.0.1:8000
"C:\xampp\php\php.exe" -S 0.0.0.0:8000 -t "%~dp0"
pause
