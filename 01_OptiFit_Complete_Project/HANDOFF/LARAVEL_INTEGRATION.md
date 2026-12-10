# Laravel integration — implementation guide

Browser → authenticated Laravel gateway → FastAPI → Gemini / SQLite. This is an integration recipe, not tested Laravel code; adapt to actual Laravel version, auth guard and database schema. Do not copy the demo main.js or standalone index.html into the site as-is.

## 1. Server-side configuration
Set `AI_ASSISTANT_URL` to the reachable private FastAPI base URL and `AI_ASSISTANT_TOKEN` to the same value as backend `INTERNAL_API_TOKEN` in Laravel's private environment. These are proposed Laravel variable names, not existing backend settings. Add config entries in config/services.php:
```php
'ai_assistant' => [
    'url' => env('AI_ASSISTANT_URL', 'http://127.0.0.1:8000'),
    'token' => env('AI_ASSISTANT_TOKEN'),
],
```
Use a protected network or TLS, keep FastAPI inaccessible to public browsers. If hosted in another container, localhost points to the Laravel container, not FastAPI; configure service DNS. Use config() in application code. Do not embed the token in Vite variables.

## 2. Gateway routes
Provide authenticated JSON POST routes `/api/chat` and `/api/smart-popup` (or change the two constants in ChatWidget.js). For session-authenticated Blade sites, register routes with web/session authentication, CSRF protection and rate limits. If using API token auth, implement the corresponding browser auth instead. Example routes in routes/web.php, with controller methods the team must implement:
```php
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::post('/api/chat', [AssistantController::class, 'chat']);
    Route::post('/api/smart-popup', [AssistantController::class, 'popup']);
});
```
In each controller validate allowlisted inputs according to API_REFERENCE.md. For chat set owner_id from `$request->user()->getAuthIdentifier()` with a stable prefix and ensure the resulting identifier matches API regex. Prefer gender/profile from authenticated account and map the actual schema; never trust browser owner_id. For popup, validate page and event; supply only relevant authorized context, not arbitrary private records or unrestricted browser-provided data. Use server-approved context where possible. Example forwarding snippet for either validated payload (not a complete controller):
```php
$upstream = Http::acceptJson()->asJson()
    ->withHeaders(['X-Internal-Token' => config('services.ai_assistant.token')])
    ->connectTimeout(5)->timeout(60)
    ->post(rtrim(config('services.ai_assistant.url'), '/') . $internalPath, $payload);
```
Here `$internalPath` is a server-selected constant `/internal/chat` or `/internal/smart-popup`, never arbitrary user input. Handle ConnectionException, validate successful JSON shape, map failures to safe JSON and status codes. Configure proxy/web server timeouts consistently. 60 seconds is a suggested starting limit, not measured Gemini latency. Apply per-user limits to both routes, handle unauthenticated requests with JSON rather than HTML redirects. Do not automatically retry a successful but unacknowledged chat request.

## 3. Mount widget
Copy `widget/src/assistant/` into e.g. `resources/js/assistant/`. Install `three` using the supplied lockfile version as reference (`^0.187.0` in package.json); use existing Laravel Vite configuration. Add a single `<div id="optifit-robot3d-root"></div>` to authenticated shared Blade layout. Include `<meta name="csrf-token" content="{{ csrf_token() }}">` for web routes and load the entry via the site's Vite setup. Example new entry module:
```js
import { createRobot3D } from './assistant/Robot3D.js';
import { createChatWidget } from './assistant/ChatWidget.js';
import './assistant/robot3d.css';
import './assistant/chat-widget.css';
const root = document.getElementById('optifit-robot3d-root');
if (root && !root.dataset.assistantMounted) {
  root.dataset.assistantMounted = 'true';
  const robot = createRobot3D(root, 'male');
  createChatWidget(root);
  window.addEventListener('assistant:chat-state', e => robot.setState(e.detail?.state));
  window.addEventListener('assistant:gender-change', e => {
    const gender = e.detail?.gender;
    if (gender === 'male' || gender === 'female') robot.setGender(gender);
  });
}
```
The example uses the exported setGender method, instead of the demo's destroy/recreate pattern. Confirm behavior in actual website. Mount once per page/document. ChatWidget does not expose a destroy method; SPA/Turbo/Livewire navigation needs persistent mount or an explicit disposal implementation before remounting. Do not overwrite site-wide theme attributes or import demo style.css without checking conflicts.

For both fetch calls in ChatWidget.js, add `Accept: application/json` and (for Laravel web/session routes) `X-CSRF-TOKEN: document.querySelector('meta[name="csrf-token"]').content` to headers, retaining Content-Type. Same-origin fetch includes session cookies by default. The shipped file does not add a CSRF header. Adjust auth and error handling as needed; never disable CSRF to make integration work.

## 4. Persona and profile events
After mount, dispatch gender first, then profile (gender switch clears current profile). Obtain values from authenticated server data using safe JSON serialization (e.g. Blade Js::from); avoid raw interpolation into JS. Example demonstration only:
```js
window.dispatchEvent(new CustomEvent('assistant:gender-change', {detail:{gender:'female'}}));
window.dispatchEvent(new CustomEvent('assistant:profile-submitted', {detail:{profile:{
  gender:'female', date_of_birth:'2000-05-01', height_cm:165, weight_kg:60,
  fitness_goal:'general_fitness', activity_level:'beginner'
}}}));
```
Existing profile listener expects date_of_birth YYYY-MM-DD, not age; it calculates age, validates 13–120, and sends age to backend. If site has age only, adapt the listener rather than invent a birthdate. Do not include missing height/weight as zero; map nullable values correctly. Keep Laravel authoritative. Changing gender or submitting profile resets conversation. Current conversation ID is in JS memory, not persistent across full navigation; preserving chat across pages is a separate integration task requiring owner-scoped restoration and privacy controls.

## 5. Page-aware popups
After persona/profile initialization and on meaningful page transitions:
```js
window.dispatchEvent(new CustomEvent('assistant:page-change', {detail:{
  page:'gym-details', event:'page_entered', context:{gym_name:'Example Gym', activities:['cardio']}
}}));
```
Use meaningful page slugs and approved data; do not fire on every render or scroll. Widget skips popups while chat is open or sending, aborts previous fetch on new event, and shows message for 3–9 seconds; aborting browser request does not guarantee upstream cancellation. Rate-limit/debounce at gateway to control cost. Popups do not require chat history. See API_REFERENCE.md for context fields.

## 6. Deployment and storage
Run FastAPI with a production process supervisor, private listener, TLS or trusted private networking. Use persistent writable volume for `ai-backend/data/conversations.db`; back up securely, establish retention and access controls. Do not serve the project root or database as static content. Keep legacy chat disabled. Restrict OpenAPI/docs and health exposure according to policy. Review provider privacy and consent for sending fitness data to Gemini; avoid unnecessary personal data. Cleanup runner previews inactive conversations older than 30 days (dry_run=True); deletion is not scheduled by this package. Establish backup, retention and tested cleanup procedure. Monitor latency, quotas, errors and database locks; plan SQLite concurrency before scaling.
