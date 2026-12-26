<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $settings = DB::table('website_settings')->where('section', 'layout');
            $saved = $settings->lockForUpdate()->value('content');
            if ($saved === null) {
                return;
            }

            $content = json_decode($saved, true, flags: JSON_THROW_ON_ERROR);
            $existing = collect($content['menus']['main'] ?? [])->keyBy('key');
            $order = ['home', 'about', 'services', 'ruqyah', 'survey', 'hijama', 'ruqyah-audio', 'supplements', 'blog', 'contact'];

            $content['menus']['main'] = array_map(function (string $key) use ($existing): array {
                $labels = $existing->get($key)['labels'] ?? [];
                if ($key === 'survey') {
                    unset($labels['en']);
                }

                return ['key' => $key, 'hidden' => false, 'labels' => $labels];
            }, $order);

            $settings->update(['content' => json_encode($content, JSON_THROW_ON_ERROR), 'updated_at' => now()]);
        });
    }

    public function down(): void
    {
        // Leave the current administrator-managed menu in place.
    }
};
