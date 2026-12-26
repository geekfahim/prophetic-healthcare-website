<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyPublication extends Model
{
    protected $fillable = ['version', 'definition'];

    protected function casts(): array
    {
        return ['definition' => 'array'];
    }
}
