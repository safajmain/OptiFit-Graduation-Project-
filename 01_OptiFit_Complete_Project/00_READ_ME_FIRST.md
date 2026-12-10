# OptiFit Apex — Shaker & Nada AI | Read me first

This handoff contains the AI assistant source, not the existing Laravel website. Start with the numbered reading map below. The runtime source is unchanged from the supplied review archive.

## Choose your next step
- **Run locally:** read `HANDOFF/START_HERE.md` and configure `ai-backend/.env` privately.
- **Integrate:** read `HANDOFF/LARAVEL_INTEGRATION.md`, then `HANDOFF/API_REFERENCE.md`.
- **Verify:** use `HANDOFF/REVIEW_AND_ACCEPTANCE.md` before release.
- **Use ChatGPT:** use the separate ChatGPT-ready archive and `DOCUMENTATION/08_CHATGPT_INTEGRATION_PROMPT.md`; never upload the private delivery with credentials.

## Reading order
| Step | File | Purpose |
|---|---|---|
| 01 | [START_HERE](HANDOFF/START_HERE.md) | Architecture, setup and dependencies |
| 02 | [README](README.md) | Original project overview (older snapshot descriptions) |
| 03 | [LARAVEL_INTEGRATION](HANDOFF/LARAVEL_INTEGRATION.md) | Mounting, authenticated gateway, CSRF, persona/profile and Smart Popups |
| 04 | [API_REFERENCE](HANDOFF/API_REFERENCE.md) | Current API request/response contracts |
| 05 | [API_CONTRACT](API_CONTRACT.md) | Original contract, supplementary |
| 06 | [INTEGRATION_GUIDE](INTEGRATION_GUIDE.md) | Original integration guide, supplementary |
| 07 | [REVIEW_AND_ACCEPTANCE](HANDOFF/REVIEW_AND_ACCEPTANCE.md) | Known limitations and acceptance tests |
| 08 | [CHATGPT prompt](DOCUMENTATION/08_CHATGPT_INTEGRATION_PROMPT.md) | Guided integration assistance |

Updated HANDOFF documents take precedence over older root documentation, particularly for persona colors and Smart Popups. Original paths are preserved so existing links and build configuration remain valid.

## Credentials and responsibility
The distributed review/source archive omits real `.env`. The private delivery is generated locally by the owner using the supplied PowerShell script and the existing final delivery archive. Keep it out of Git and AI uploads. Do not expose GEMINI_API_KEY or INTERNAL_API_TOKEN to browsers. The Laravel team must implement the authenticated gateway, profile mapping, mounting and page events. Live Gemini and Laravel integration have not been verified. The separate gym recommendation system is not included.
