
@echo off
title OptiFit - Start All Services

echo Starting OptiFit...

start "Laravel" cmd /k "php artisan serve"
start "Vite" cmd /k "npm run dev"
start "Gym Recommendation API" cmd /k "cd gym-recommendation && python api.py"
start "Shaker Nada AI" cmd /k "cd Shaker-Nada-AI-feature-immersive-ai-experience\ai-backend && uvicorn main:app --host 127.0.0.1 --port 8002"

echo.
echo OptiFit services are starting...
pause
