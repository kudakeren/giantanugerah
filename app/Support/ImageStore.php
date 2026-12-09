<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores an uploaded image safely: the file is decoded and re-encoded with GD (stripping any embedded
 * payload/metadata), resized, given a random name, and written to the public disk. SVG is never accepted.
 */
final class ImageStore
{
    public const MAX_BYTES = 5 * 1024 * 1024;
    public const MAX_SIDE = 8000;
    private const ALLOWED = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

    public static function store(UploadedFile $file, string $dir = 'uploads', int $maxWidth = 1920): string
    {
        $path = $file->getRealPath();
        if (! $path || $file->getSize() > self::MAX_BYTES) {
            throw new RuntimeException('Image too large.');
        }

        $info = @getimagesize($path);
        if (! $info || ! in_array($info[2], self::ALLOWED, true)) {
            throw new RuntimeException('Unsupported image type.');
        }
        if ($info[0] > self::MAX_SIDE || $info[1] > self::MAX_SIDE || $info[0] < 1 || $info[1] < 1) {
            throw new RuntimeException('Image dimensions not allowed.');
        }

        $raw = file_get_contents($path);
        $src = $raw === false ? false : @imagecreatefromstring($raw);
        if (! $src) {
            throw new RuntimeException('Image could not be decoded.');
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w > $maxWidth) {
            $nh = (int) round($h * ($maxWidth / $w));
            $dst = imagecreatetruecolor($maxWidth, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        $webp = function_exists('imagewebp');
        $ext = $webp ? 'webp' : 'jpg';
        $name = trim($dir, '/').'/'.Str::random(40).'.'.$ext;

        ob_start();
        if ($webp) {
            imagepalettetotruecolor($src);
            imagealphablending($src, true);
            imagesavealpha($src, true);
            imagewebp($src, null, 82);
        } else {
            imagejpeg($src, null, 85);
        }
        $bytes = (string) ob_get_clean();
        imagedestroy($src);

        if ($bytes === '') {
            throw new RuntimeException('Image could not be encoded.');
        }

        Storage::disk('public')->put($name, $bytes);

        return $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }
}
