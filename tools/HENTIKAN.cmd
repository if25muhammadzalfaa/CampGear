@echo off
setlocal
title CampGear - Hentikan jadwal
choice.exe /C YN /N /M "Hentikan jadwal CampGear di komputer ini? [Y/N] "
if errorlevel 2 exit /b 0
powershell.exe -NoProfile -NonInteractive -Command "$ErrorActionPreference='Stop'; Unregister-ScheduledTask -TaskName 'CampGear-Sinkron-Katalog' -Confirm:$false"
if errorlevel 1 (
    echo Periksa Task Scheduler. Jadwal mungkin sudah tidak ada.
) else (
    echo Jadwal di laptop sudah dihapus. Barang yang tersimpan tetap ada.
)
pause
