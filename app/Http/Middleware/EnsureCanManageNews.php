<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class EnsureCanManageNews
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && \App\Models\User::query()->whereKey($request->user()->getAuthIdentifier())->where('can_manage_news', true)->exists(), 403);
        return $next($request);
    }
}
