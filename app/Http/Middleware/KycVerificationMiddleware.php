<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KycVerificationMiddleware {
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {
        $kyc_required = cache()->get('setting')->kyc_required;
        if ($kyc_required && !auth()->user()->kyc_verify) {
            return to_route('account.edit', ['tab' => 'kyc'])->with(['message' => __('KYC verification is required to proceed.'),'alert-type' => 'error']);
        }
        return $next($request);
    }
}
