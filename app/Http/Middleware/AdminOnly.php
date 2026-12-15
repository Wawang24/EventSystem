<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            Log::warning('RBAC VIOLATION', ['user' => $request->user()?->id, 'url' => $request->fullUrl(), 'ip' => $request->ip()]);
            abort(403, 'Admins only.');
        }
        return $next($request);
    }
}
