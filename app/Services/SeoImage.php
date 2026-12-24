<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SeoImage
{
    public static function path(string $id): string
    {
        return "seo-images/{$id}.jpg";
    }

    public static function store(UploadedFile $file): string
    {
        $bytes = RasterImage::jpeg($file);
        if ($bytes === null) {
            throw ValidationException::withMessages(['image' => __('seo.invalid_image')]);
        }

        $id = (string) Str::uuid();
        if (! Storage::disk('local')->put(self::path($id), $bytes)) {
            throw ValidationException::withMessages(['image' => __('seo.write_failed')]);
        }

        return $id;
    }

    public static function remove(?string $id): void
    {
        if ($id) {
            Storage::disk('local')->delete(self::path($id));
        }
    }
}
