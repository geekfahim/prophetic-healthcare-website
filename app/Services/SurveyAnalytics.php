<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SurveyAnalytics
{
    public static function count(int $publication, array $buckets): void
    {
        sort($buckets);
        DB::table('survey_metrics')->insertOrIgnore(array_map(fn ($bucket) => [
            'publication_id' => $publication, 'bucket' => $bucket, 'count' => 0,
        ], $buckets));

        DB::table('survey_metrics')->where('publication_id', $publication)->whereIn('bucket', $buckets)->increment('count');
    }
}
