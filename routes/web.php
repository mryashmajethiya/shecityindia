<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/the-human-city-podcast', function () {
    $podcasts = \App\Podcast::orderBy('episode', 'desc')->get();
    return view('podcast', compact('podcasts'));
})->name('podcast');

Route::get('/resources', function () {
    $resources = \App\ResourceItem::latest()->get();
    return view('resources.index', compact('resources'));
})->name('resources.index');

Route::get('/resources/{slug}', function ($slug) {
    return view('resources.show', ['slug' => $slug]);
})->name('resources.show');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return redirect()->route('admin.dashboard')->with('status', 'Logged in successfully!');
})->name('login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');

    // Podcasts
    // Podcasts
    Route::get('/podcasts', [App\Http\Controllers\AdminController::class, 'podcastsIndex'])->name('podcasts.index');
    Route::get('/podcasts/create', [App\Http\Controllers\AdminController::class, 'podcastsCreate'])->name('podcasts.create');
    Route::post('/podcasts', [App\Http\Controllers\AdminController::class, 'podcastsStore'])->name('podcasts.store');
    Route::get('/podcasts/{id}/edit', [App\Http\Controllers\AdminController::class, 'podcastsEdit'])->name('podcasts.edit');
    Route::put('/podcasts/{id}', [App\Http\Controllers\AdminController::class, 'podcastsUpdate'])->name('podcasts.update');
    Route::delete('/podcasts/{id}', [App\Http\Controllers\AdminController::class, 'podcastsDestroy'])->name('podcasts.destroy');

    // Resources
    Route::get('/resources', [App\Http\Controllers\AdminController::class, 'resourcesIndex'])->name('resources.index');
    Route::get('/resources/create', [App\Http\Controllers\AdminController::class, 'resourcesCreate'])->name('resources.create');
    Route::post('/resources', [App\Http\Controllers\AdminController::class, 'resourcesStore'])->name('resources.store');
    Route::get('/resources/{id}/edit', [App\Http\Controllers\AdminController::class, 'resourcesEdit'])->name('resources.edit');
    Route::put('/resources/{id}', [App\Http\Controllers\AdminController::class, 'resourcesUpdate'])->name('resources.update');
    Route::delete('/resources/{id}', [App\Http\Controllers\AdminController::class, 'resourcesDestroy'])->name('resources.destroy');
});

