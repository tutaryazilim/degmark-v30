<?php

namespace App\Http\Middleware;

use App\Exceptions\DemoModeEnabledException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoModeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (strtoupper(config('app.app_mode')) !== 'LIVE') {
            $allowedRoutes = [
                'login', 'register', 'user-register', 'user-login',
                'user-verification', 'logout', 'admin.login',
                'admin.store-login', 'admin.logout','add.cart','remove.cart','apply-coupon'
            ];
            $allNotAllowedGetRoutes = [
                'admin.addons.update.status'
            ];
            if ($request->routeIs(...$allowedRoutes) || $request->method() == 'GET' && !request()->routeIs(...$allNotAllowedGetRoutes)) {
                return $next($request);
            }

            if ($request->ajax() || $request->isXmlHttpRequest()) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('This Is Demo Version. You Can Not Change Anything'),
                ], 403);
            }

            throw new DemoModeEnabledException();
        }

        return $next($request);
    }
}
