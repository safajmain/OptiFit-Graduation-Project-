# OptiFit Apex — Shaker & Nada AI | Engineering handoff

Source snapshot: OptiFit-AI-Review.zip, received December 10, 2026. Backend application version 0.4.0. This package includes the current source and updated companion documentation; no runtime source was changed. Read this file first, then API_REFERENCE.md and LARAVEL_INTEGRATION.md. Where older root documents differ, these companion documents describe the inspected snapshot.

## Deliverables and ownership
- `widget/`: procedural Three.js robot, chat, smart popups, responsive CSS, standalone Vite demo. No external 3D model is required. Both personas share lime/black colors; geometry and facial details distinguish them. Full-screen backdrop blur is disabled by the final CSS override.
- `ai-backend/`: FastAPI, Gemini client, SQLite persistence, cleanup preview and tests. The configured model string is `gemini-3.5-flash-lite`; verify access with the team's Gemini account.
- Laravel authentication, database-to-profile mapping, gateway routes, page event dispatch, mounting and hosting are the website team's responsibility. The gym recommendation engine is not included.

## Run locally (Windows PowerShell)
From the extracted project root, in terminal 1:
```powershell
cd ai-backend
python -m venv .venv
.\.venv\Scripts\python.exe -m pip install -r requirements.txt
# Only if .env is not already present:
Copy-Item .env.example .env
# Edit .env privately before continuing.
.\.venv\Scripts\python.exe -m uvicorn main:app --host 127.0.0.1 --port 8000
```
Use Python 3.12 as the project's CI does. Dependency installation has not been verified in this review. Set `GEMINI_API_KEY`, `INTERNAL_API_TOKEN` (at least 32 characters), `ENABLE_LEGACY_CHAT=false`. The sample token may not meet the minimum length; replace it. Keep credentials server-side. The same token must be used by Laravel. If receiving credentials separately, put them at `ai-backend/.env`; do not overwrite an existing valid file.

Terminal 2, from project root:
```powershell
cd widget
npm ci
npm run dev
```
Node engine from lockfile: ^20.19.0 or >=22.12.0. Open the URL printed by Vite (normally http://127.0.0.1:5173). Backend health: http://127.0.0.1:8000/health; OpenAPI: /openapi.json; Swagger: /docs. Health does not check Gemini. `npm run build` produces widget/dist, a standalone demo build, not a Laravel plugin. The Vite development proxy reads the token from the backend .env and uses fixed owner `local-development-user`; never deploy it as authentication.

## Before release
Read REVIEW_AND_ACCEPTANCE.md. The existing README describes obsolete blue/pink colors and omits Smart Popups; use these updated companion documents. Do not deploy the demo profile page to replace the actual website. No actual credentials or private conversation database are included. Share any real .env through a restricted team channel, never through frontend assets or Git.
