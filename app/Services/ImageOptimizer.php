<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    /**
     * Store an uploaded image cleanly and optimize its file size in-place or
     * as WebP without altering pixel dimensions or visual quality.
     */
    public static function storeOptimized(
        UploadedFile $file,
        string $directory,
        string $disk = 'public'
    ): string {
        $storedPath = $file->store($directory, $disk);

        if (! $storedPath) {
            return '';
        }

        return self::optimizeStoredFile($storedPath, $disk);
    }

    /**
     * Optimize an already-stored raster image on the given filesystem disk.
     * Preserves original pixel width, height, aspect ratio, and PNG transparency.
     */
    public static function optimizeStoredFile(
        string $relativePath,
        string $disk = 'public',
        int $jpgQuality = 84,
        int $webpQuality = 85,
        int $alphaWebpQuality = 90
    ): string {
        if (! function_exists('imagewebp')) {
            self::syncPublicMirror($relativePath);
            return $relativePath;
        }

        $storage = Storage::disk($disk);
        if (! $storage->exists($relativePath)) {
            return $relativePath;
        }

        $ext = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        if (! in_array($ext, ['png', 'jpg', 'jpeg'], true)) {
            self::syncPublicMirror($relativePath);
            return $relativePath;
        }

        $fullPath = $storage->path($relativePath);
        $info = @getimagesize($fullPath);
        if (! $info || empty($info[0]) || empty($info[1])) {
            self::syncPublicMirror($relativePath);
            return $relativePath;
        }

        $origWidth  = (int) $info[0];
        $origHeight = (int) $info[1];
        $origBytes  = @filesize($fullPath) ?: 0;

        if ($origBytes <= 0) {
            return $relativePath;
        }

        $im = self::loadGdImage($fullPath, $info[2]);
        if (! $im) {
            self::syncPublicMirror($relativePath);
            return $relativePath;
        }

        $finalPath = $relativePath;

        try {
            if ($ext === 'png') {
                if (! imageistruecolor($im)) {
                    imagepalettetotruecolor($im);
                }
                imagealphablending($im, false);
                imagesavealpha($im, true);

                $isAlpha = self::hasAlphaTransparency($im, $origWidth, $origHeight);
                $q = $isAlpha ? $alphaWebpQuality : $webpQuality;

                $tmpWebp = $fullPath . '.opt.webp';
                if (@imagewebp($im, $tmpWebp, $q) && self::isValidOptimized($tmpWebp, $origWidth, $origHeight, $origBytes)) {
                    $webpRel  = preg_replace('/\.png$/i', '.webp', $relativePath);
                    $webpFull = preg_replace('/\.png$/i', '.webp', $fullPath);
                    if (@rename($tmpWebp, $webpFull)) {
                        if ($webpFull !== $fullPath && file_exists($fullPath)) {
                            @unlink($fullPath);
                        }
                        $finalPath = $webpRel;
                        self::syncPublicMirror($finalPath, $disk === 'public' ? $relativePath : null);
                        return $finalPath;
                    }
                }
                @unlink($tmpWebp);
            } else {
                // JPG / JPEG: normalize orientation first only if Orientation tag exists
                $im = self::normalizeExifOrientation($im, $fullPath);
                $curW = imagesx($im);
                $curH = imagesy($im);

                $tmpJpg = $fullPath . '.opt.jpg';
                imageinterlace($im, true);
                if (@imagejpeg($im, $tmpJpg, $jpgQuality) && self::isValidOptimized($tmpJpg, $curW, $curH, $origBytes)) {
                    @rename($tmpJpg, $fullPath);
                    clearstatcache(true, $fullPath);
                } else {
                    @unlink($tmpJpg);
                }
            }
        } finally {
            imagedestroy($im);
        }

        self::syncPublicMirror($finalPath);
        return $finalPath;
    }

    /**
     * When public/storage is a physical directory copy (not a symlink/junction),
     * keep newly written public disk files mirrored into public/storage.
     */
    public static function syncPublicMirror(string $newRelPath, ?string $oldRelPath = null): void
    {
        $publicStorage = public_path('storage');
        if (! is_dir($publicStorage) || is_link($publicStorage)) {
            return;
        }

        if ($oldRelPath && $oldRelPath !== $newRelPath) {
            $oldMirror = $publicStorage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($oldRelPath, '/'));
            if (is_file($oldMirror)) {
                @unlink($oldMirror);
            }
        }

        $src = storage_path('app/public/' . ltrim($newRelPath, '/'));
        $dst = $publicStorage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($newRelPath, '/'));
        if (! is_file($src)) {
            return;
        }

        $dir = dirname($dst);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @copy($src, $dst);
    }

    /**
     * Delete a stored file (and any converted .webp sibling) from both public disk
     * and non-symlink public/storage mirror.
     */
    public static function deletePublicFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $clean = ltrim(preg_replace('#^(public/|storage/)#', '', $relativePath), '/');
        $candidates = [$clean];
        if (preg_match('/\.(png|jpe?g)$/i', $clean)) {
            $candidates[] = preg_replace('/\.(png|jpe?g)$/i', '.webp', $clean);
        }

        $disk = Storage::disk('public');
        $publicStorage = public_path('storage');
        foreach ($candidates as $cand) {
            if ($disk->exists($cand)) {
                $disk->delete($cand);
            }
            if (is_dir($publicStorage) && ! is_link($publicStorage)) {
                $mir = $publicStorage . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cand);
                if (is_file($mir)) {
                    @unlink($mir);
                }
            }
        }
    }

    private static function loadGdImage(string $path, int $imageType)
    {
        return match ($imageType) {
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };
    }

    private static function isValidOptimized(string $path, int $expectedW, int $expectedH, int $origBytes): bool
    {
        if (! is_file($path)) {
            return false;
        }
        $newBytes = @filesize($path) ?: 0;
        if ($newBytes <= 0 || $newBytes >= $origBytes) {
            return false;
        }
        $info = @getimagesize($path);
        return $info && (int) $info[0] === $expectedW && (int) $info[1] === $expectedH;
    }

    private static function hasAlphaTransparency($im, int $w, int $h): bool
    {
        $stepX = max(1, intdiv($w, 40));
        $stepY = max(1, intdiv($h, 40));
        for ($y = 0; $y < $h; $y += $stepY) {
            for ($x = 0; $x < $w; $x += $stepX) {
                $rgba = imagecolorat($im, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                if ($alpha > 0) {
                    return true;
                }
            }
        }
        return false;
    }

    private static function normalizeExifOrientation($im, string $path)
    {
        if (! function_exists('exif_read_data')) {
            return $im;
        }
        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        return match ($orientation) {
            3 => imagerotate($im, 180, 0),
            6 => imagerotate($im, -90, 0),
            8 => imagerotate($im, 90, 0),
            default => $im,
        };
    }
}
