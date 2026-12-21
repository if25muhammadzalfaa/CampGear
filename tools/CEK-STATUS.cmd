@echo off
setlocal
title CampGear - Status sinkronisasi
powershell.exe -NoProfile -NonInteractive -Command "$t=Get-ScheduledTask -TaskName 'CampGear-Sinkron-Katalog' -ErrorAction SilentlyContinue; if($t){$t | Get-ScheduledTaskInfo | Format-List -Property @('LastRunTime','NextRunTime','LastTaskResult')}else{Write-Host 'Jadwal CampGear belum terdeteksi.'}"
if exist "%LOCALAPPDATA%\CampGear\status.txt" (
    type "%LOCALAPPDATA%\CampGear\status.txt"
) else (
    echo Belum ada hasil.
)
echo.
pause
