<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('tln_media_url')) {
    /**
     * Resolve a stored image or static asset path to a valid URL,
     * transparently falling back to an optimized .webp sibling when present.
     */
    function tln_media_url(?string $path, ?string $default = null): ?string
    {
        if (! $path) {
            return $default ? tln_media_url($default) : null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        $clean = preg_replace('#^(?:it-memebers-association/public/|public/)#', '', ltrim($path, '/'));

        if (Str::startsWith($clean, ['assets/', 'img/'])) {
            return asset(tln_resolve_public_image_path($clean));
        }

        $relStorage = preg_replace('#^storage/#', '', $clean);

        if (file_exists(public_path('storage/' . $relStorage)) || Storage::disk('public')->exists($relStorage)) {
            return asset('storage/' . $relStorage);
        }

        if (preg_match('/\.(png|jpe?g)$/i', $relStorage)) {
            $webpRel = preg_replace('/\.(png|jpe?g)$/i', '.webp', $relStorage);
            if (file_exists(public_path('storage/' . $webpRel)) || Storage::disk('public')->exists($webpRel)) {
                return asset('storage/' . $webpRel);
            }
        }

        return asset('storage/' . $relStorage);
    }
}

if (! function_exists('tln_resolve_public_image_path')) {
    /**
     * Resolve a public-relative asset path, preferring a generated .webp
     * when the original raster asset was replaced by an optimized .webp copy.
     */
    function tln_resolve_public_image_path(string $relativePath): string
    {
        $clean = ltrim($relativePath, '/');

        if (file_exists(public_path($clean))) {
            return $clean;
        }

        if (preg_match('/\.(png|jpe?g)$/i', $clean)) {
            $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $clean);
            if (file_exists(public_path($webp))) {
                return $webp;
            }
        }

        return $clean;
    }
}
