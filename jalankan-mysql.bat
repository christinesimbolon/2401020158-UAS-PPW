@echo off
title MySQL UAS PPW - database uas_ppw
echo ============================================================
echo  Menjalankan MySQL khusus UAS PPW (port 3306)
echo  Data directory : C:\xampp\mysql\data_ppw
echo  Database       : uas_ppw
echo  Biarkan jendela ini tetap terbuka selama aplikasi dipakai.
echo  Tekan Ctrl+C untuk menghentikan MySQL.
echo ============================================================
echo.
"C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\data_ppw\my.ini" --standalone --console
echo.
echo MySQL berhenti.
pause
