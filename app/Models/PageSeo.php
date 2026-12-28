<?php

namespace App\Models;

use App\Services\SeoImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $settings = WebsiteSetting::current();
        $homeImage = $this->page === 'home' ? null : self::publicRecord(['page' => 'home', 'locale' => $this->locale])?->shareImage();
        if ($homeImage) {
            return $homeImage;
        }

        $globalId = $settings['seo']['image_id'];
        if ($globalId && Storage::disk('local')->exists(MediaAsset::path($globalId))) {
            $media = MediaAsset::images()->find($globalId);

            return [
                'url' => route('media.image', $globalId),
                'alt' => ($media?->{'alt_'.$this->locale} ?: $media?->alt_bn) ?: $settings['general']['name_'.$this->locale],
            ];
        }

        $path = match ($this->page) {
            'about', 'blog', 'branches', 'contact', 'faq', 'hijama', 'massage', 'ruqyah' => 'images/pages/'.$this->page.'.webp',
            'acupuncture', 'supplements' => 'images/services/'.$this->page.'.webp',
            'ruqyah-audio' => 'images/services/audio.webp',
            default => null,
        };

        return $path ? ['url' => asset($path), 'type' => 'image/webp', 'alt' => $this->defaultTitle()]
            : ['url' => asset('frontend/assets/logo.png'), 'type' => 'image/png', 'alt' => $settings['general']['name_'.$this->locale]];
    }

    public function defaultTitle(): string
    {
        $brand = WebsiteSetting::current()['general']['name_'.$this->locale];

        $heading = __('page-search.'.$this->page.'.0', [], $this->locale);
        if ($heading === 'page-search.'.$this->page.'.0') {
            $heading = __('nav.'.$this->page, [], $this->locale);
        }

        if (Str::contains($heading, $brand)) {
            return $heading;
        }

        return $this->page === 'home' ? $brand.' — '.$heading : $heading.' — '.$brand;
    }

    public function defaultDescription(): string
    {
        $key = 'page-search.'.$this->page.'.1';
        $description = __($key, [], $this->locale);

        return $description === $key ? __('meta.'.$this->page, [], $this->locale) : $description;
    }
}
