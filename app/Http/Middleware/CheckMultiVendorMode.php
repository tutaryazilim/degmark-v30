<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMultiVendorMode {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {
        $vendor_type = cache()->get('setting')->vendor_type ?? 'single';
        if ($vendor_type == 'multi') {
            return $next($request);
        }
        abort(404);
    }
}
