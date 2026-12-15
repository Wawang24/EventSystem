<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class LogSuspicious
{
    private const PATTERNS = '/(<script|onerror\s*=|union\s+select|\bor\b\s+1=1|\'\s*or\s*\'|--\s|\.\.\/|\/etc\/passwd|sleep\(|<\?php)/i';
    public function handle(Request $request, Closure $next)
    {
        $blob = urldecode($request->getQueryString() ?? '').' '.json_encode($request->except(['password', 'password_confirmation']));
        if (preg_match(self::PATTERNS, $blob)) {
            Log::warning('SUSPICIOUS REQUEST', ['ip' => $request->ip(), 'method' => $request->method(),
                'url' => $request->path(), 'user' => $request->user()?->id, 'payload' => mb_substr($blob, 0, 300)]);
        }
        return $next($request);
    }
}
