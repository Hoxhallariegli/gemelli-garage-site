<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

if (! function_exists('format_date')) {
    /**
     * Format a date string or Carbon instance to a readable format.
     */
    function format_date(string|Carbon $date, string $format = 'jS M Y'): string
    {
        if (! $date instanceof Carbon) {
            $date = Carbon::parse($date);
        }

        return $date->format($format);
    }
}

if (! function_exists('can')) {
    /**
     * Helper to check if the authenticated user has a specific permission.
     */
    function can(string $permission): bool
    {
        return auth()->check() && auth()->user()->can($permission);
    }
}

if (! function_exists('cannot')) {
    /**
     * Helper to check if the authenticated user does not have a specific permission.
     */
    function cannot(string $permission): bool
    {
        return ! can($permission);
    }
}

if (! function_exists('abort_if_cannot')) {
    /**
     * Helper to abort the request if the user lacks permission.
     */
    function abort_if_cannot(string $permission, int $code = 403, string $message = 'Forbidden'): void
    {
        if (cannot($permission)) {
            abort($code, $message);
        }
    }
}

if (! function_exists('add_user_log')) {
    /**
     * Custom helper to create audit trail user logs.
     */
    function add_user_log(array $data): void
    {
        try {
            \App\Models\AuditTrail::create([
                'user_id' => auth()->id(),
                'tenant_id' => auth()->user()?->tenant_id ?? 1,
                'title' => $data['title'] ?? '',
                'link' => $data['link'] ?? '',
                'reference_id' => $data['id'] ?? 0,
                'section' => $data['section'] ?? '',
                'type' => $data['type'] ?? '',
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('add_user_log failed: ' . $e->getMessage());
        }
    }
}

if (! function_exists('get_initials')) {
    /**
     * Get initials from name string.
     */
    function get_initials(string $name): string
    {
        $words = explode(' ', trim($name));
        $initials = '';
        foreach ($words as $w) {
            if (!empty($w)) {
                $initials .= mb_substr($w, 0, 1);
            }
        }
        return strtoupper($initials ?: mb_substr($name, 0, 2));
    }
}

if (! function_exists('create_avatar')) {
    /**
     * Create avatar image with initials.
     */
    function create_avatar(string $name, string $filename, string $path = 'users/', string $disk = 'public'): string
    {
        try {
            if (class_exists(\Laravolt\Avatar\Facade::class)) {
                Storage::disk($disk)->makeDirectory($path);
                \Laravolt\Avatar\Facade::create($name)->save(Storage::disk($disk)->path($path.$filename), 100);
                return $path.$filename;
            }
        } catch (\Throwable $e) {}

        try {
            $targetDir = storage_path('app/public/' . rtrim($path, '/'));
            if (!\Illuminate\Support\Facades\File::exists($targetDir)) {
                \Illuminate\Support\Facades\File::makeDirectory($targetDir, 0755, true);
            }

            $targetPath = $targetDir . '/' . $filename;
            $initials = get_initials($name);

            if (extension_loaded('gd')) {
                $im = imagecreatetruecolor(200, 200);
                $bg = imagecolorallocate($im, 40, 167, 69);
                $text = imagecolorallocate($im, 255, 255, 255);
                imagefill($im, 0, 0, $bg);

                $font = 5;
                $fw = imagefontwidth($font) * strlen($initials);
                $fh = imagefontheight($font);
                $x = (200 - $fw) / 2;
                $y = (200 - $fh) / 2;
                imagestring($im, $font, (int)$x, (int)$y, $initials, $text);

                imagepng($im, $targetPath);
                imagedestroy($im);

                return rtrim($path, '/') . '/' . $filename;
            }
        } catch (\Throwable $e) {}

        return rtrim($path, '/') . '/' . $filename;
    }
}

if (! function_exists('is_active_route')) {
    /**
     * Helper to check if the current route matches given names for active menu styling.
     */
    function is_active_route(array|string $routes, string $activeClass = 'active', string $defaultClass = ''): string
    {
        $routes = (array) $routes;

        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return $activeClass;
            }
        }

        return $defaultClass;
    }
}

if (! function_exists('get_active_tenant_id')) {
    /**
     * Helper to get the active tenant ID for the current context.
     */
    function get_active_tenant_id(): ?int
    {
        return auth()->check() ? auth()->user()->tenant_id : null;
    }
}

if (! function_exists('in_array_r')) {
    /**
     * Recursive in_array check for nested arrays.
     */
    function in_array_r(string|int $needle, array $haystack, bool $strict = false): bool
    {
        foreach ($haystack as $item) {
            if (($strict ? $item === $needle : $item === $needle) || (is_array($item) && in_array_r($needle, $item, $strict))) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('storage_exists')) {
    function storage_exists(?string $file, string $disk = 'public'): bool
    {
        if (empty($file)) {
            return false;
        }

        $cleanPath = ltrim(str_replace('storage/', '', $file), '/');

        if (file_exists(public_path($file)) || file_exists(public_path('storage/' . $cleanPath))) {
            return true;
        }

        if (file_exists(storage_path('app/public/' . $cleanPath)) || file_exists(storage_path('app/' . $cleanPath))) {
            return true;
        }

        try {
            return Storage::disk($disk)->exists($cleanPath);
        } catch (\Throwable $e) {
            return false;
        }
    }
}

if (! function_exists('storage_url')) {
    function storage_url(?string $file): string
    {
        if (empty($file)) return '';

        if (str_starts_with($file, 'http') || str_starts_with($file, 'data:')) {
            return $file;
        }

        $cleanPath = ltrim(str_replace('storage/', '', $file), '/');

        if (file_exists(public_path($file))) {
            return asset($file);
        }

        if (file_exists(public_path('storage/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }

        // Shared hosting route fallback for Hostinger
        return route('storage.file', ['path' => $cleanPath]);
    }
}

if (! function_exists('to_api')) {
    /**
     * Helper to return a standardized API response.
     */
    function to_api(mixed $data = null, ?string $message = null, int $status = 200, array $headers = []): \App\Http\Responses\ApiResponse
    {
        return new \App\Http\Responses\ApiResponse($data, $message, $status, $headers);
    }
}
