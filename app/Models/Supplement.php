<?php

namespace App\Models;

use App\Services\CmsContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class Supplement extends Model
{
    protected $fillable = [
        'slug', 'name_bn', 'name_en', 'size_bn', 'size_en', 'description_bn', 'description_en', 'price', 'image_id', 'image_path',
    ];

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }

    public static function catalog(array $snapshot): Collection
    {
        try {
            return self::orderBy('id')->get();
        } catch (QueryException $exception) {
            if (! in_array($exception->errorInfo[1] ?? null, [1044, 1045, 1049, 1146, 2002, 2003, 2006], true)
                && ! str_contains($exception->getMessage(), 'no such table: supplements')) {
                throw $exception;
            }

            return collect(self::legacyRows($snapshot))->map(fn (array $row) => new self($row));
        }
    }

    public static function legacyRows(array $snapshot): array
    {
        return collect(config('supplements'))->map(fn (array $product, string $slug) => [
            'slug' => $slug,
            'name_bn' => CmsContent::copy($snapshot, 'bn', 'supplement.product_'.$slug),
            'name_en' => CmsContent::copy($snapshot, 'en', 'supplement.product_'.$slug),
            'size_bn' => $product['size'] ? __('supplement.size_'.$product['size'], [], 'bn') : null,
            'size_en' => $product['size'] ? __('supplement.size_'.$product['size'], [], 'en') : null,
            'price' => $product['price'],
            'image_path' => 'images/supplements/'.$slug.'.webp',
        ])->values()->all();
    }

    public function imageUrl(): ?string
    {
        return $this->image_id ? route('media.image', $this->image_id) : ($this->image_path ? asset($this->image_path) : null);
    }
}
