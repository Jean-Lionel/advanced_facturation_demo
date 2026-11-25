<?php

namespace App\Http\Middleware;

use App\Models\AdvancedActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LogAdvancedUsage
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->user() && $request->route() && $request->route()->getName() !== 'advanced.activity-logs.index') {
            AdvancedActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => Str::limit($request->route()->getName() ?: $request->method(), 120, ''),
                'method' => $request->method(),
                'path' => Str::limit('/' . ltrim($request->path(), '/'), 255, ''),
                'status_code' => $response->getStatusCode(),
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }
}
