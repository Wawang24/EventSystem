# Security Config & Defense/Patch Log (ITM 112)
## Production .env
APP_ENV=production | APP_DEBUG=false | SESSION_SECURE_COOKIE=true | SESSION_HTTP_ONLY=true | LOG_LEVEL=warning
`.env` is in .gitignore; web root is /public so .env is not served.
## Controls
| Control | Where |
|---|---|
| Strong password | AuthController (Password rule) |
| RBAC | AdminOnly middleware, `admin` alias |
| IDOR ownership | EventController::authorizeOwner |
| SQLi | Eloquent / bound params, escaped LIKE |
| XSS | Blade `{{ }}` escaping + CSP header |
| Upload | mimes+mimetypes jpg/png, max 2MB, random filename |
| CSRF | @csrf on all forms |
| Rate limit | throttle:5,1 on login/register |
| Logging | storage/logs/laravel.log (FAILED LOGIN, IDOR ATTEMPT, RBAC VIOLATION, SUSPICIOUS REQUEST) |
## Attacks Detected (fill after testing)
| Date/Time | Attacker | Endpoint | Log entry | Patch applied |
|---|---|---|---|---|
