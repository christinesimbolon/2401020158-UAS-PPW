@echo off
title Laravel UAS PPW - http://127.0.0.1:8000
cd /d "C:\UAS PPW"
echo ============================================================
echo  Menjalankan aplikasi Laravel di http://127.0.0.1:8000
echo  Pastikan MySQL sudah berjalan (jalankan-mysql.bat).
echo  Tekan Ctrl+C untuk menghentikan server.
echo ============================================================
echo.
php artisan serve --host=127.0.0.1 --port=8000
echo.
echo Server berhenti.
pause
