<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CreateStorageLink
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $link = public_path('storage');
        $target = storage_path('app/public');

        if (!File::exists($link) && File::exists($target)) {
            try {
                if (PHP_OS_FAMILY === 'Windows') {
                    // Windows: Use junction instead of symlink
                    exec("mklink /J \"$link\" \"$target\"");
                } else {
                    // Linux/Mac: Use symlink
                    symlink($target, $link);
                }
            } catch (\Exception $e) {
                // Silently fail if symlink creation fails
            }
        }

        return $next($request);
    }
}
