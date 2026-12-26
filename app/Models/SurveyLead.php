<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyLead extends Model
{
    protected $fillable = [
        'publication_id', 'name', 'phone', 'category_bn', 'category_en', 'consent_locale', 'consented_at',
        'completed_at', 'obtained_score', 'possible_score', 'percentage', 'result_bn', 'result_en',
    ];

    protected function casts(): array
    {
        return ['consented_at' => 'datetime', 'completed_at' => 'datetime', 'percentage' => 'decimal:2'];
    }

    public static function latinDigits(string $value): string
    {
        return strtr($value, array_combine(mb_str_split('০১২৩৪৫৬৭৮৯'), range(0, 9)));
    }

    public static function phoneNumber(string $value): string
    {
        $compact = preg_replace('/[\s()-]+/u', '', self::latinDigits($value));

        return preg_replace('/^\+?88(?=01)/', '', $compact ?? '');
    }
}
