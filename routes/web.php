<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $locale = app()->getLocale();

    $featuredBlogPosts = \App\Models\BlogPost::active()
        ->featured()
        ->ordered()
        ->take(3)
        ->get()
        ->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'title' => $item->getTranslation('title', $locale, false) ?: $item->getTranslation('title', 'en', false),
                'description' => $item->getTranslation('description', $locale, false) ?: $item->getTranslation('description', 'en', false),
                'category' => $item->getTranslation('category', $locale, false) ?: $item->getTranslation('category', 'en', false),
                'image' => $item->image,
                'tags' => $item->tags ?? [],
                'results' => $item->getTranslation('results', $locale, false) ?: $item->getTranslation('results', 'en', false),
            ];
        });

    return Inertia::render('Index', [
        'featuredProjects' => $featuredBlogPosts,
    ]);
});

Route::get('/about', function () {
    return Inertia::render('About');
});

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{service}', [ServiceController::class, 'show']);

Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/{blogPost}', [BlogController::class, 'show']);

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Static Pages
Route::get('/privacy-policy', fn() => inertia()->render('PrivacyPolicy'))->name('privacy-policy');
Route::get('/terms-of-service', fn() => inertia()->render('TermsOfService'))->name('terms-of-service');

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

require __DIR__ . '/auth.php';
