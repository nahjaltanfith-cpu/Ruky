@echo off
REM Runs Ruky locally: Laragon (MySQL), Laravel backend on :8000, Vue frontend on :5173.
setlocal
set "ROOT=%~dp0"
set "LARAGON=G:\setup\laragon\laragon.exe"

echo [1/4] Opening Laragon...
if exist "%LARAGON%" (
  start "" "%LARAGON%"
) else (
  echo Laragon not found at %LARAGON% - edit the LARAGON line in this file.
)

echo [2/4] Waiting for MySQL on port 3306 (up to 60s). If it does not start, press "Start All" in Laragon.
powershell -NoProfile -Command "$t=0; while($t -lt 60){ if((Test-NetConnection 127.0.0.1 -Port 3306 -WarningAction SilentlyContinue).TcpTestSucceeded){ Write-Host 'MySQL is up.'; exit 0 }; Start-Sleep 2; $t+=2 }; Write-Host 'MySQL is not up yet - start it from Laragon, the backend will connect once it is running.'"

echo [3/4] Starting backend (http://localhost:8000)...
start "Ruky Backend" cmd /k "cd /d "%ROOT%backend" && php artisan serve --port=8000"

echo [4/4] Starting frontend (http://localhost:5173)...
start "Ruky Frontend" cmd /k "cd /d "%ROOT%frontend" && npm run dev"

timeout /t 6 /nobreak >nul
start "" "http://localhost:5173"
echo Done. Close the "Ruky Backend" and "Ruky Frontend" windows to stop.
endlocal
