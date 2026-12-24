<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Saves an uploaded picture on the public disk as a WebP no larger than the
 * site needs, so a 6 MB phone photo reaches visitors as a few hundred KB.
 * Anything that can't be converted safely is stored as it came.
 */
class ImageUpload
{
    /** Largest upload accepted, in KB. What ends up on the site is far smaller. */
    public const MAX_KB = 12288;

    private const QUALITY = 82;

    /** @param  int  $side  longest side in pixels after shrinking */
    public static function store(UploadedFile $file, string $folder, int $side = 2000): string
    {
        $webp = self::webp($file, $side);

        if ($webp === null) {
            return $file->store($folder, 'public');
        }

        $path = $folder.'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $webp);

        return $path;
    }

    private static function webp(UploadedFile $file, int $side): ?string
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);

        // GIFs may be animated, and GD would keep only the first frame.
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || ! function_exists('imagewebp') || ! self::fitsInMemory($info[0], $info[1])) {
            return null;
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
        };

        if (! $image) {
            return null;
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $image = self::shrink($image, $side);

        if ($info[2] === IMAGETYPE_JPEG) {
            $image = self::upright($image, $path);
        }

        ob_start();
        $done = imagewebp($image, null, self::QUALITY);
        $webp = (string) ob_get_clean();

        $resized = max($info[0], $info[1]) > $side;

        return $done && $webp !== '' && ($resized || strlen($webp) < $file->getSize()) ? $webp : null;
    }

    private static function shrink(GdImage $image, int $side): GdImage
    {
        $scale = $side / max(imagesx($image), imagesy($image));

        if ($scale >= 1) {
            return $image;
        }

        $small = imagecreatetruecolor(max(1, (int) round(imagesx($image) * $scale)), max(1, (int) round(imagesy($image) * $scale)));
        imagealphablending($small, false);
        imagesavealpha($small, true);
        imagecopyresampled($small, $image, 0, 0, 0, 0, imagesx($small), imagesy($small), imagesx($image), imagesy($image));

        return $small;
    }

    /** Phones save photos sideways with a note on how to turn them. WebP loses the note, so turn them here. */
    private static function upright(GdImage $image, string $path): GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($path)['Orientation'] ?? 1) : 1;

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }

        $turn = [3 => 180, 5 => 90, 6 => -90, 7 => -90, 8 => 90][$orientation] ?? 0;

        return $turn ? imagerotate($image, $turn, 0) : $image;
    }

    /** GD needs about 5 bytes a pixel, twice while resizing. Running out would be a white page. */
    private static function fitsInMemory(int $width, int $height): bool
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        return $limit <= 0 || memory_get_usage() + $width * $height * 5 + 40 * 1024 ** 2 < $limit;
    }
}
