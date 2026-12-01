<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ImageUploadService
{
    protected $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Upload and compress image. Returns relative path to public folder.
     * Supports SVG, TIFF, WEBP, JPEG, PNG, GIF.
     */
    public function upload($file, $folder, $maxWidth = 1000, $quality = 75)
    {
        if (!$file) return null;

        try {
            // 1. Ensure target directory exists in public/
            $targetDir = public_path($folder);
            if (!File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $ext = strtolower(is_string($file) ? pathinfo($file, PATHINFO_EXTENSION) : ($file->getClientOriginalExtension() ?: $file->extension()));
            $mime = is_string($file) ? '' : (string) $file->getMimeType();

            // Handle SVG directly without GD raster conversion
            if ($ext === 'svg' || str_contains($mime, 'svg') || str_contains($mime, 'xml')) {
                $name = Str::random(30) . '.svg';
                $file->move($targetDir, $name);
                return $folder . '/' . $name;
            }

            // Handle TIFF directly if GD fails or convert
            if (in_array($ext, ['tif', 'tiff']) || str_contains($mime, 'tiff')) {
                try {
                    $image = $this->manager->read($file->getRealPath());
                    $name = Str::random(30) . '.webp';
                    $targetPath = $targetDir . '/' . $name;
                    if ($image->width() > $maxWidth) {
                        $image->scale(width: $maxWidth);
                    }
                    $encoded = $image->toWebp($quality);
                    $encoded->save($targetPath);
                    return $folder . '/' . $name;
                } catch (\Throwable $ex) {
                    $name = Str::random(30) . '.' . $ext;
                    $file->move($targetDir, $name);
                    return $folder . '/' . $name;
                }
            }

            // Standard raster image processing to WebP
            $name = Str::random(30) . '.webp';
            $targetPath = $targetDir . '/' . $name;

            $image = $this->manager->read($file->getRealPath());

            if ($image->width() > $maxWidth) {
                $image->scale(width: $maxWidth);
            }

            $encoded = $image->toWebp($quality);
            $encoded->save($targetPath);

            return $folder . '/' . $name;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Image upload/compression failed: " . $e->getMessage());

            try {
                $targetDir = public_path($folder);
                if (!File::exists($targetDir)) {
                    File::makeDirectory($targetDir, 0755, true);
                }
                $origExt = is_string($file) ? 'jpg' : ($file->getClientOriginalExtension() ?: 'jpg');
                $name = Str::random(30) . '.' . $origExt;
                $file->move($targetDir, $name);
                return $folder . '/' . $name;
            } catch (\Throwable $ex) {
                return $file->store($folder, 'public_uploads');
            }
        }
    }

    public function delete($path)
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
