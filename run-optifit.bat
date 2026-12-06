
@echo off
title OptiFit - Full Project Launcher

set "ROOT=%~dp0"
set "AI=%USERPROFILE%\OneDrive\Desktop\Shaker-Nada-AI\Shaker-Nada-AI-feature-immersive-ai-experience\ai-backend"

echo ==================================
echo       Starting OptiFit
echo ==================================

if not exist "%ROOT%artisan" (
    echo ERROR: Laravel project not found.
    pause
    exit /b 1
)

if not exist "%ROOT%gym-recommendation\api.py" (
    echo ERROR: Recommendation API not found.
    pause
    exit /b 1
)

if not exist "%AI%\main.py" (
    echo ERROR: AI Backend not found.
    pause
    exit /b 1
)

start "OptiFit Laravel" cmd /k "cd /d ""%ROOT%"" && php artisan serve --host=127.0.0.1 --port=8000"

start "OptiFit Recommendations" cmd /k "cd /d ""%ROOT%gym-recommendation"" && python api.py"

start "OptiFit AI Chat" cmd /k "cd /d ""%AI%"" && python -m uvicorn main:app --host 127.0.0.1 --port 8002"
timeout /t 4 /nobreak >nul

start http://127.0.0.1:8000

echo OptiFit startup commands sent.
