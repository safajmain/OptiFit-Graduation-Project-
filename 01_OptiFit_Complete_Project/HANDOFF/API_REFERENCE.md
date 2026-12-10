# API reference — current FastAPI source

Base URL locally: http://127.0.0.1:8000. JSON requests use Content-Type: application/json. All `/internal/*` endpoints require `X-Internal-Token` (server-side secret). Browser should call authenticated Laravel routes instead. Backend errors normally use `{"detail": ...}`; validation errors may contain arrays. Laravel should normalize errors and keep secrets private.

| Method | Path | Authentication | Response |
|---|---|---|---|
| GET | /health | None | {"status":"ok","ai_provider":"gemini"} |
| GET | /internal/check | Internal token | {"status":"authorized"} |
| POST | /internal/chat | Internal token | reply, conversation_id |
| POST | /internal/smart-popup | Internal token | message, robot_state, display_seconds |
| POST | /chat | Legacy; disabled by default | reply, conversation_id |
| GET | /docs, /openapi.json | Default FastAPI docs | Interactive docs/schema; restrict in production |

## Chat
Browser path `/api/chat`; Laravel forwards to `/internal/chat`. Example server-side request:
```json
{"owner_id":"user:42","message":"كيف أبدأ التمرين؟","gender":"male","conversation_id":null,"profile":{"age":23,"height_cm":175,"weight_kg":75,"fitness_goal":"muscle_gain","activity_level":"beginner"}}
```
- owner_id required, 1–128 characters, regex `^[A-Za-z0-9:_-]+$`; derive from authenticated account, never trust client identity.
- message required, 1–2000 characters, whitespace-only rejected.
- gender male/female, default male; conversation_id string or null, default null; profile object or null, default null.
- Profile fields optional: age integer 13–120, height_cm number 80–250, weight_kg number 20–350, fitness_goal string max 80, activity_level beginner/intermediate/advanced. Send current values each turn; separate user profile is not persisted by backend.
Example response (illustrative, not a live response):
```json
{"reply":"ابدأ بتمارين بسيطة وتدرّج بالشدة.","conversation_id":"example-conversation-id"}
```
Use returned ID on the next turn, never fabricate an ID. Different owner or missing conversation gives 404; persona mismatch 409. New session uses null. Widget keeps ID in memory; page reload loses it. Gender/profile change resets the session. Backend sends stored history plus current profile to Gemini, then saves successful turns. Serialize concurrent requests for one conversation.

## Smart Popups
Browser path `/api/smart-popup`; Laravel forwards to `/internal/smart-popup`. Example:
```json
{"page":"gym-details","event":"page_entered","gender":"female","context":{"gym_name":"Example Gym","distance_km":2.5,"activities":["cardio"],"fitness_goal":"general_fitness"}}
```
page required 1–60 chars, regex `^[a-z][a-z0-9-]*$`; event required 1–64, regex `^[a-z][a-z0-9_]*$`; gender defaults male; context object defaults empty. Unknown/null context fields are discarded. Allowed non-null fields:
| Field | Validation |
|---|---|
| age | integer 13–120 |
| height_cm | finite number 80–250 |
| weight_kg | finite number 20–350 |
| distance_km | finite number 0–500 |
| activity_level | beginner/intermediate/advanced |
| fitness_goal, gym_name, opening_hours | nonblank strings max 80,120,250 respectively |
| activities, facilities | arrays of at most 15 nonblank strings, each max 80 |
Filtered serialized context max 3000 UTF-8 bytes. Response example (illustrative):
```json
{"message":"هذا النادي فيه كارديو، ممكن يناسب هدفك!","robot_state":"happy","display_seconds":5}
```
message 1–240 chars, robot_state idle/happy/thinking, display_seconds integer 3–9. No owner_id or conversation_id in this endpoint; it does not write chat history. Authenticate and throttle the Laravel gateway anyway. Popup prompt requests Jordanian Arabic and only supplied context. The page names are examples, not a fixed backend registry.

## Error handling
401 invalid internal token; 404 missing/inaccessible conversation or disabled legacy chat; 409 persona mismatch; 422 invalid payload/context; 429 Gemini quota/rate limit; 502 other Gemini API error or invalid/empty output; 503 Gemini unavailable or transport error. Gemini 503 API errors are retried up to three attempts total with 1s and 2s delays; transport errors are not retried by this handler. Avoid blind retries of chat writes. Preserve status where appropriate, show friendly messages, do not expose raw upstream exceptions. Unexpected server errors may also occur. Proxy may return 400, 405, 413 or 502 locally.
