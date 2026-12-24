<?php

use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\MediaAssetController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\RuqyahAudioController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SiteLayoutController;
use App\Http\Controllers\Admin\SurveyEditorController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\WelcomeAudioController;
use App\Http\Middleware\AdminLocale;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(AdminLocale::class)->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [SessionController::class, 'create'])->name('login');
        Route::post('login', [SessionController::class, 'store'])
            ->middleware('throttle:5,1')->name('authenticate');
    });

    Route::middleware(['auth:admin', 'cache.headers:no_store;private'])->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::prefix('seo/pages')->name('seo.')->controller(PageSeoController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::prefix('{page}/{language}')
                ->where([
                    'page' => implode('|', array_keys(config('prophetic.pages'))),
                    'language' => implode('|', config('prophetic.locales')),
                ])
                ->group(function () {
                    Route::get('/', 'edit')->name('edit');
                    Route::put('/', 'update')->name('update');
                });
        });
        Route::prefix('pages')->name('cms.')->controller(CmsPageController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{key}', 'edit')->where('key', '[a-z0-9-]{1,150}')->name('edit');
            Route::put('/{key}', 'update')->where('key', '[a-z0-9-]{1,150}')->name('update');
            Route::post('/{key}/preview/{language}', 'livePreview')
                ->where(['key' => '[a-z0-9-]{1,150}', 'language' => 'bn|en'])
                ->middleware('throttle:120,1')->name('live-preview');
            Route::get('/{key}/preview/{language}', 'preview')
                ->where(['key' => '[a-z0-9-]{1,150}', 'language' => 'bn|en'])->name('preview');
        });
        Route::prefix('site-layout')->name('layout.')->controller(SiteLayoutController::class)->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::post('/preview/{language}', 'preview')->whereIn('language', ['bn', 'en'])
                ->middleware('throttle:120,1')->name('preview');
        });
        Route::prefix('survey')->name('survey.')->controller(SurveyEditorController::class)->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->name('update');
            Route::get('/preview/{language}', 'preview')->whereIn('language', ['bn', 'en'])->name('preview');
        });
        Route::prefix('media')->name('media.')->controller(MediaAssetController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::post('/audio', 'storeAudio')->name('audio.store');
            Route::get('/{asset}', 'edit')->whereUuid('asset')->name('edit');
            Route::put('/{asset}', 'update')->whereUuid('asset')->name('update');
        });
        Route::prefix('settings/ruqyah-audio')->name('ruqyah-audio.')->controller(RuqyahAudioController::class)->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::put('/', 'update')->middleware('throttle:10,1')->name('update');
            Route::put('/recordings/{video}', 'recording')->where('video', '[A-Za-z0-9_-]{11}')->name('recording');
        });
        Route::get('settings/welcome-audio', [WelcomeAudioController::class, 'edit'])->name('welcome-audio.edit');
        Route::put('settings/welcome-audio', [WelcomeAudioController::class, 'update'])->name('welcome-audio.update');
        Route::prefix('settings/{section}')->name('settings.')
            ->where(['section' => 'general|contact|social'])
            ->controller(WebsiteSettingController::class)->group(function () {
                Route::get('/', 'edit')->name('edit');
                Route::put('/', 'update')->name('update');
            });
        Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
    });
});
