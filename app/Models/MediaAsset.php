<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class MediaAsset extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'label', 'alt_bn', 'alt_en', 'archived_at', 'audio_mime'];

    public static function audioReady(): bool
    {
        return once(fn () => Schema::hasColumn('media_assets', 'audio_mime'));
    }

    public function scopeImages(Builder $query): Builder
    {
        return self::audioReady() ? $query->whereNull('audio_mime') : $query;
    }

    public static function imageExists(): Exists
    {
        $rule = Rule::exists('media_assets', 'id');

        return self::audioReady() ? $rule->whereNull('audio_mime') : $rule;
    }

    public static function audioFilename(string $id, string $mime): string
    {
        return $id.($mime === 'audio/mpeg' ? '.mp3' : '.wav');
    }

    public static function path(string $id): string
    {
        return "cms-media/{$id}.jpg";
    }
}
