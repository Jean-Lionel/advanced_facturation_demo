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

        $routeName = $request->route() ? $request->route()->getName() : null;
        $isRelevantWrite = in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)
            && is_string($routeName)
            && preg_match('/^advanced\.(organisations|members|transactions|transaction_types|documents|users)\.(store|update)$/', $routeName);

        if ($request->user() && $isRelevantWrite) {
            AdvancedActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => Str::limit($routeName, 120, ''),
                'method' => $request->method(),
                'path' => Str::limit('/' . ltrim($request->path(), '/'), 255, ''),
                'status_code' => $response->getStatusCode(),
                'ip_address' => $request->ip(),
            ]);
        }

        return $response;
    }
}
