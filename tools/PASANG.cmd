@echo off
setlocal EnableExtensions DisableDelayedExpansion
title CampGear - Sinkronisasi ke Laragon
set "CG_FOLDER=%~dp0"
set "CG_SCRIPT=%~dp0ambil-katalog.php"
if not exist "%~dp0..\config\database.php" goto salahfolder
if not exist "%~dp0..\.env" goto salahfolder
if not exist "%CG_SCRIPT%" goto salahfolder
for %%D in ("%~dp0..\..\..\bin\php") do set "CG_BIN=%%~fD"
set "CG_PHP="
for /f "delims=" %%D in ('dir /b /ad /o-n "%CG_BIN%\php-*" 2^>nul') do (
    if not defined CG_PHP if exist "%CG_BIN%\%%D\php.exe" if exist "%CG_BIN%\%%D\php.ini" set "CG_PHP=%CG_BIN%\%%D\php.exe"
)
if not defined CG_PHP for /f "delims=" %%D in ('where.exe php.exe 2^>nul') do if not defined CG_PHP set "CG_PHP=%%D"
if not defined CG_PHP goto nophp
for %%D in ("%CG_PHP%") do set "CG_WORK=%%~dpD"
echo.
echo CampGear - pemasangan di komputer ini
echo PHP     %CG_PHP%
echo Proyek  %CG_FOLDER%..
echo.
echo Program menambahkan barang baru dan foto dari repositori CampGear
echo ke MySQL Laragon, lalu mengecek ulang tiap menit selama login Windows.
echo Pastikan MySQL sudah aktif dan database lokal sudah dicadangkan.
echo.
choice.exe /C YN /N /M "Jalankan dan pasang jadwal? [Y/N] "
if errorlevel 2 exit /b 0
pushd "%CG_WORK%"
"%CG_PHP%" -r "exit(PHP_VERSION_ID >= 80100 ? 0 : 1);"
if errorlevel 1 (
    popd
    goto nophp
)
"%CG_PHP%" "%CG_SCRIPT%"
set "CG_EXIT=%errorlevel%"
popd
if not "%CG_EXIT%"=="0" if not "%CG_EXIT%"=="2" goto gagal
set "CG_RUN=%CG_PHP%"
if exist "%CG_WORK%php-win.exe" set "CG_RUN=%CG_WORK%php-win.exe"
powershell.exe -NoProfile -NonInteractive -Command "$ErrorActionPreference='Stop'; $act=New-ScheduledTaskAction -Execute $env:CG_RUN -Argument ([string][char]34 + $env:CG_SCRIPT + [string][char]34) -WorkingDirectory $env:CG_WORK; $trig=New-ScheduledTaskTrigger -Once -At ((Get-Date).AddMinutes(1)) -RepetitionInterval (New-TimeSpan -Minutes 1); $settings=New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable -MultipleInstances IgnoreNew -ExecutionTimeLimit (New-TimeSpan -Minutes 3); $identity=[System.Security.Principal.WindowsIdentity]::GetCurrent().Name; $principal=New-ScheduledTaskPrincipal -UserId $identity -LogonType Interactive -RunLevel Limited; Register-ScheduledTask -TaskName 'CampGear-Sinkron-Katalog' -Action $act -Trigger $trig -Settings $settings -Principal $principal -Description 'Menyalin tambahan katalog publik CampGear ke Laragon setiap menit.' -Force | Out-Null"
if errorlevel 1 goto gagal
echo.
echo Jadwal CampGear-Sinkron-Katalog sudah terpasang.
echo Gunakan CEK-STATUS.cmd untuk melihat hasil terakhir.
pause
exit /b 0

:salahfolder
echo Salin folder tools ke dalam proyek CampGear, sejajar dengan config dan .env.
goto gagal
:nophp
echo PHP 8.1 atau lebih baru dengan php.ini perlu tersedia di Laragon.
:gagal
echo Jadwal belum berhasil dipasang ulang. Periksa pesan di atas.
pause
exit /b 1
