<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Resize gambar jika melebihi batas lebar lalu konversi ke WebP
     * menggunakan PHP GD agar ukuran transfer di HP tetap ringan.
     * Fallback ke store() biasa jika GD gagal memproses file.
     */
    public static function storeOptimized(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1200,
        int $quality = 82,
        string $disk = 'public',
    ): string {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return $file->store($directory, $disk);
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false) {
            return $file->store($directory, $disk);
        }

        $source = @imagecreatefromstring($raw);
        if ($source === false) {
            return $file->store($directory, $disk);
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        if ($origWidth <= 0 || $origHeight <= 0) {
            imagedestroy($source);

            return $file->store($directory, $disk);
        }

        $targetWidth = $origWidth > $maxWidth ? $maxWidth : $origWidth;
        $targetHeight = (int) round($origHeight * ($targetWidth / $origWidth));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $origWidth,
            $origHeight,
        );

        ob_start();
        $ok = imagewebp($canvas, null, $quality);
        $webpBytes = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if (! $ok || $webpBytes === false || $webpBytes === '') {
            return $file->store($directory, $disk);
        }

        $path = trim($directory, '/') . '/' . Str::random(40) . '.webp';
        Storage::disk($disk)->put($path, $webpBytes);

        return $path;
    }
}
