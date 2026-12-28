<?php

use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\MediaAssetController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\RuqyahAudioController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SearchSettingsController;
use App\Http\Controllers\Admin\SiteLayoutController;
use App\Http\Controllers\Admin\SupplementController;
use App\Http\Controllers\Admin\SurveyEditorController;
use App\Http\Controllers\Admin\SurveyLeadController;
use App\Http\Controllers\Admin\UserController;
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

    Route::middleware(['auth:admin', 'auth.session', 'cache.headers:no_store;private'])->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::get('settings/password', [UserController::class, 'password'])->name('password.edit');
        Route::put('settings/password', [UserController::class, 'changePassword'])->middleware('throttle:10,1')->name('password.update');
        Route::put('settings/users/{user}/password', [UserController::class, 'resetPassword'])
            ->whereNumber('user')->middleware('throttle:10,1')->name('users.password');
        Route::resource('settings/users', UserController::class)->except('show')->middlewareFor('destroy', 'throttle:10,1');
        Route::prefix('blog')->name('blog.')->controller(BlogPostController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/settings', 'imageSettings')->name('settings');
            Route::put('/settings', 'updateImageSettings')->name('settings.update');
            Route::get('/{post}/edit', 'edit')->whereNumber('post')->name('edit');
            Route::put('/{post}', 'update')->whereNumber('post')->name('update');
            Route::post('/{post}/unpublish', 'unpublish')->whereNumber('post')->name('unpublish');
            Route::get('/{post}/preview/{language}', 'preview')->whereNumber('post')->whereIn('language', ['bn', 'en'])->name('preview');
        });
        Route::resource('supplements', SupplementController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::get('seo/global', [SearchSettingsController::class, 'edit'])->name('search.edit');
        Route::put('seo/global', [SearchSettingsController::class, 'update'])->name('search.update');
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
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/leads', [SurveyLeadController::class, 'index'])->name('leads');
            Route::post('/leads/data', [SurveyLeadController::class, 'data'])->middleware('throttle:90,1')->name('leads.data');
            Route::prefix('{survey}')->where(['survey' => '[0-9]+', 'language' => 'bn|en'])->group(function () {
                Route::get('/edit', 'edit')->name('edit');
                Route::put('/', 'update')->name('update');
                Route::post('/move', 'move')->name('move');
                Route::post('/visibility', 'visibility')->name('visibility');
                Route::post('/duplicate', 'duplicate')->name('duplicate');
                Route::get('/preview/{language}', 'preview')->name('preview');
                Route::post('/preview/{language}/score', 'previewScore')->middleware('throttle:60,1')->name('preview-score');
                Route::get('/analytics', 'analytics')->name('analytics');
            });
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
