<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->createStorageSymlink();
    }

    /**
     * Create storage symlink if it doesn't exist
     */
    private function createStorageSymlink(): void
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
    }
}
