<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class RasterImage
{
    public static function jpeg(UploadedFile $file): ?string
    {
        // Re-encode the raster. Never publish the original filename, metadata or trailing bytes.
        $source = @imagecreatefromstring($file->get());
        if (! $source) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $canvas = imagecreatetruecolor($width, $height);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $source, 0, 0, 0, 0, $width, $height);
        ob_start();
        try {
            $encoded = imagejpeg($canvas, null, 88);
            $bytes = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        return $encoded && $bytes ? $bytes : null;
    }
}
