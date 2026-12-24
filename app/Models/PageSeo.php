<?php

namespace App\Models;

use App\Services\SeoImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;

class PageSeo extends Model
{
    protected $fillable = [
        'page', 'locale', 'slug', 'title', 'description', 'indexable',
        'og_title', 'og_description', 'twitter_title', 'twitter_description',
    ];

    protected function casts(): array
    {
        return ['indexable' => 'boolean'];
    }

    public static function publicRecord(array $criteria): ?self
    {
        try {
            return static::where($criteria)->first();
        } catch (QueryException $exception) {
            // Keep the pre-CMS site available before migration or during a MySQL outage.
            if (! in_array($exception->errorInfo[1] ?? null, [1044, 1045, 1049, 1146, 2002, 2003, 2006], true)
                && ! str_contains($exception->getMessage(), 'no such table: page_seos')) {
                throw $exception;
            }

            return null;
        }
    }

    public function shareImage(): ?array
    {
        if (! $this->image_id || ! Storage::disk('local')->exists(SeoImage::path($this->image_id))) {
            return null;
        }

        return ['url' => route('seo.image', $this->image_id), 'alt' => $this->image_alt];
    }

    public function fallbackImage(): ?array
    {
        if ($this->page === 'home') {
            return null;
        }

        return self::publicRecord(['page' => 'home', 'locale' => $this->locale])?->shareImage();
    }

    public function defaultTitle(): string
    {
        $brand = WebsiteSetting::current()['general']['name_'.$this->locale];

        return __('nav.'.$this->page, [], $this->locale).' — '.$brand;
    }

    public function defaultDescription(): string
    {
        return __('meta.'.$this->page, [], $this->locale);
    }
}
