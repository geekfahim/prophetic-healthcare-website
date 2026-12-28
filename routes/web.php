<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SurveyResponseController;
use App\Http\Middleware\SetLocale;
use App\Models\MediaAsset;
use App\Services\SeoImage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('cms-media/{id}.jpg', function (string $id) {
    $path = Storage::disk('local')->path(MediaAsset::path($id));
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/jpeg',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->whereUuid('id')->withoutMiddleware('web')->name('media.image');

Route::get('cms-audio/{id}', function (string $id) {
    abort_unless(MediaAsset::audioReady(), 404);
    $asset = MediaAsset::findOrFail($id);
    abort_unless(in_array($asset->audio_mime, ['audio/mpeg', 'audio/wav'], true), 404);
    $path = Storage::disk('local')->path('cms-media/'.MediaAsset::audioFilename($id, $asset->audio_mime));
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => $asset->audio_mime,
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->whereUuid('id')->withoutMiddleware('web')->name('media.audio');

Route::get('seo-images/{id}.jpg', function (string $id) {
    $path = Storage::disk('local')->path(SeoImage::path($id));
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'image/jpeg',
        'X-Content-Type-Options' => 'nosniff',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->whereUuid('id')->withoutMiddleware('web')->name('seo.image');

// Content-hashed font files can be cached without starting a session.
Route::get('/frontend/fonts/{file}', function (string $file) {
    $path = resource_path('fonts/'.$file);
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'font/woff2',
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('file', '[a-z0-9-]+\.woff2')->withoutMiddleware('web');

Route::get('sitemap.xml', [SearchController::class, 'sitemap'])->name('search.sitemap');
Route::get('robots.txt', [SearchController::class, 'robots'])->name('search.robots');

Route::get('/', [PageController::class, 'redirect']);
Route::get('/contact-us', [PageController::class, 'redirect'])->defaults('page', 'contact');
Route::post('/contact-us', [InquiryController::class, 'store'])->middleware('throttle:5,1')->name('inquiry.store');

Route::prefix('{locale}')->whereIn('locale', config('prophetic.locales'))->middleware(SetLocale::class)->group(function () {
    foreach (config('prophetic.pages') as $page => $path) {
        Route::get($path, [PageController::class, 'show'])->name($page);
    }

    Route::get('blog/{slug}', [PageController::class, 'showBlogPost'])
        ->where('slug', '[a-z0-9-]{1,150}')->name('blog.post');

    Route::get('ruqyah-audio/titles', [PageController::class, 'ruqyahAudioTitles'])
        ->middleware('throttle:30,1')->name('ruqyah-audio.titles');

    Route::post('ruqyah/self-diagnosis/{survey}/start', [SurveyResponseController::class, 'start'])
        ->whereNumber('survey')->middleware('throttle:30,1')->name('survey.start');
    Route::post('ruqyah/self-diagnosis/{survey}/result', [SurveyResponseController::class, 'submit'])
        ->whereNumber('survey')->middleware('throttle:30,1')->name('survey.submit');

    Route::get('p/{slug}', [PageController::class, 'custom'])
        ->where('slug', '[a-z0-9-]{1,150}')->name('cms.page');

    Route::get('{slug}', [PageController::class, 'alias'])
        ->where('slug', '[a-z0-9\x{0980}-\x{09FF}-]{1,150}')->name('page.alias');
});

require __DIR__.'/admin.php';

Route::fallback([SearchController::class, 'legacy']);
