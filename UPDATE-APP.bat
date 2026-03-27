@echo off
setlocal

cd /d "%~dp0"

echo ============================================
echo CBT Docker Update and Restart
echo Root   : %cd%
echo ============================================
echo.
echo Menjalankan git pull, build, lalu start ulang Docker stack...
echo.

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0ops\start-docker-stack.ps1"
set "EXIT_CODE=%ERRORLEVEL%"

echo.
if "%EXIT_CODE%"=="0" (
    echo Proses selesai tanpa error.
) else (
    echo Proses gagal dengan exit code %EXIT_CODE%.
    echo Cek pesan error di atas sebelum mencoba lagi.
)
echo.
pause
exit /b %EXIT_CODE%
