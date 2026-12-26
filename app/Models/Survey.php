<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    protected $fillable = ['draft', 'position', 'revision', 'enabled', 'current_publication_id'];

    protected function casts(): array
    {
        return ['draft' => 'array', 'enabled' => 'boolean', 'revision' => 'integer', 'position' => 'integer', 'current_publication_id' => 'integer'];
    }

    public function currentPublication(): BelongsTo
    {
        return $this->belongsTo(SurveyPublication::class, 'current_publication_id');
    }

    public function publications(): HasMany
    {
        return $this->hasMany(SurveyPublication::class);
    }
}
