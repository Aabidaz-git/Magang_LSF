<?php

namespace App\Http\Middleware;

use App\Models\UserActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    /**
     * Handle an incoming request and log navigation activity.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log hanya request non-asset yang memiliki user login
        if ($request->user() && ! $request->is('_boost/*', '*/build/*', 'favicon.ico')) {
            UserActivityLog::create([
                'user_id'    => $request->user()->id,
                'user_name'  => $request->user()->name,
                'user_role'  => $request->user()->role,
                'action'     => strtoupper($request->method()),
                'module'     => $this->resolveModule($request->path()),
                'description'=> $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 255),
            ]);
        }

        return $response;
    }

    private function resolveModule(string $path): string
    {
        return match (true) {
            str_starts_with($path, 'admin')       => 'Admin',
            str_starts_with($path, 'tenaga-sensor') => 'Tenaga Sensor',
            str_starts_with($path, 'pengunjung')  => 'Pengunjung',
            str_starts_with($path, 'login')       => 'Auth',
            str_starts_with($path, 'logout')      => 'Auth',
            default                               => 'Umum',
        };
    }
}

