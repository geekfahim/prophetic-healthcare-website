<?php

namespace App\Models;

use App\Services\WelcomeAudio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class WebsiteSetting extends Model
{
    protected $primaryKey = 'section';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['section', 'content'];

    protected function casts(): array
    {
        return ['content' => 'array'];
    }

    public static function defaults(): array
    {
        return [
            'layout' => [],
            'seo' => [
                'verification' => null, 'measurement_id' => null, 'image_id' => null,
                'redirects' => [
                    '/blo' => ['locale' => 'bn', 'page' => 'blog'],
                    '/suppliment' => ['locale' => 'bn', 'page' => 'supplements'],
                    '/ruqyah-audio' => ['locale' => 'bn', 'page' => 'ruqyah-audio'],
                ],
            ],
            'blog' => ['image_id' => null],
            'welcome_audio' => WelcomeAudio::defaults(),
            'ruqyah_audio' => ['playlist' => null, 'recordings' => []],
            'survey' => [],
            'general' => ['name_bn' => config('prophetic.name_bn'), 'name_en' => config('prophetic.name')],
            'contact' => [
                'phone' => config('prophetic.phone'),
                'whatsapp' => config('prophetic.whatsapp') === '88'.config('prophetic.phone') ? null : config('prophetic.whatsapp'),
                'email' => config('prophetic.email'),
            ],
            'social' => [
                'facebook' => config('prophetic.social.facebook'),
                'youtube' => config('prophetic.social.youtube'),
                'reviews' => config('prophetic.reviews'),
            ],
        ];
    }

    public static function current(): array
    {
        return once(function () {
            $settings = self::defaults();
            try {
                foreach (self::all() as $row) {
                    if (isset($settings[$row->section])) {
                        $settings[$row->section] = array_replace($settings[$row->section], $row->content);
                    }
                }
            } catch (QueryException $exception) {
                // Keep public pages available before migration or during a database outage.
                if (! in_array($exception->errorInfo[1] ?? null, [1044, 1045, 1049, 1146, 2002, 2003, 2006], true)
                    && ! str_contains($exception->getMessage(), 'no such table: website_settings')) {
                    throw $exception;
                }
            }

            return $settings;
        });
    }
}
