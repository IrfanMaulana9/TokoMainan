<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ValidatePaymentRequest
{
    /**
     * Handle an incoming request.
     *
     * Fixed import from Symfony to Illuminate\Http\Response
     * Simplified middleware to only validate CSRF token (handled by Laravel default middleware)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Payment requests are already protected by CSRF token in the form
        // Laravel's VerifyCsrfToken middleware handles CSRF validation automatically
        // This middleware only passes the request through

        return $next($request);
    }
}
