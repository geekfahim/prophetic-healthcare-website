<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class CmsPage extends Model
{
    protected $fillable = ['key', 'built_in', 'draft', 'published'];

    protected function casts(): array
    {
        return [
            'built_in' => 'boolean',
            'draft' => 'array',
            'published' => 'array',
            'revision' => 'integer',
        ];
    }

    public static function forPublicPage(string $key, bool $builtIn): ?self
    {
        try {
            return self::where('key', $key)->where('built_in', $builtIn)->whereNotNull('published')->first();
        } catch (QueryException $exception) {
            if (! in_array($exception->errorInfo[1] ?? null, [1044, 1045, 1049, 1146, 2002, 2003, 2006], true)
                && ! str_contains($exception->getMessage(), 'no such table: cms_pages')) {
                throw $exception;
            }

            return null;
        }
    }
}
