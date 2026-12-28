<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    public const DEFAULT_IMAGE = 'images/pages/blog.webp';

    public const SEARCH_FIELDS = [
        'seo_title' => 160,
        'seo_description' => 320,
        'og_title' => 160,
        'og_description' => 320,
        'twitter_title' => 160,
        'twitter_description' => 320,
    ];

    protected $fillable = ['slug', 'draft', 'published', 'published_at', 'revision'];

    protected function casts(): array
    {
        return ['draft' => 'array', 'published' => 'array', 'published_at' => 'datetime', 'revision' => 'integer'];
    }

    public function scopeLive(Builder $query): Builder
    {
        return $query->whereNotNull('published')->where('published_at', '<=', now());
    }

    public function scopeMatching(Builder $query, string $term, string $version): Builder
    {
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $matches) use ($term, $version) {
            foreach (['title', 'excerpt', 'category'] as $field) {
                foreach (['bn', 'en'] as $locale) {
                    $matches->orWhere($version.'->'.$field.'->'.$locale, 'like', '%'.$term.'%');
                }
            }
        });
    }

    public static function text(?array $snapshot, string $key, string $locale): string
    {
        return ($snapshot[$key][$locale] ?? '') ?: ($snapshot[$key]['bn'] ?? '');
    }

    public static function image(?array $snapshot, ?string $defaultImage, string $locale, bool $verifyFile = false): array
    {
        $featured = $snapshot['image_id'] ?? null;
        foreach (array_unique(array_filter([$featured, $defaultImage])) as $id) {
            if (! $verifyFile || Storage::disk('local')->exists(MediaAsset::path($id))) {
                return [
                    'url' => route('media.image', $id), 'type' => 'image/jpeg',
                    'alt' => $id === $featured ? self::text($snapshot, 'image_alt', $locale) : '',
                ];
            }
        }

        return ['url' => asset(self::DEFAULT_IMAGE), 'type' => 'image/webp', 'alt' => ''];
    }

    public static function articleHtml(array $snapshot, string $locale): string
    {
        return Str::markdown(self::text($snapshot, 'body', $locale), [
            'html_input' => 'strip', 'allow_unsafe_links' => false,
            'max_nesting_level' => 30, 'max_delimiters_per_line' => 150,
        ]);
    }
}
