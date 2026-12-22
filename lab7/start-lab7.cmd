@echo off
setlocal
cd /d "%~dp0"
where docker >nul 2>&1 || set "PATH=%ProgramFiles%\Docker\Docker\resources\bin;%PATH%"
docker version || goto failed
call npm ci || goto failed
call npm run build || goto failed
if not exist .env copy .env.example .env
docker compose config --quiet || goto failed
docker compose up -d || goto failed
docker compose exec -T --user application app composer install --no-interaction --prefer-dist || goto failed
findstr /b /c:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
 docker compose exec -T --user application app php artisan key:generate || goto failed
)
docker compose exec -T --user application app php artisan config:clear || goto failed
docker compose exec -T --user application app php artisan migrate --seed || goto failed
docker compose exec -T --user application app php artisan scramble:export --path=api.json || goto failed
docker compose exec -T --user application app php artisan route:list
docker compose exec -T --user application app php artisan db:show --counts
curl.exe -fsS http://localhost:8187/api/catalog -o NUL || goto failed
echo READY: http://localhost:8187
pause
exit /b 0
:failed
echo Setup failed. Please send the last lines above.
pause
exit /b 1
