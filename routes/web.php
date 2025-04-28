<?php

use Illuminate\Support\Facades\Route;
use NQT\ThemeThemPho\Controllers\ThemeThemPhoController;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\Base.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
    ),
], function () {
    Route::get('/', [ThemeThemPhoController::class, 'index']);
    Route::get('auth/dang-xuat', [ThemeThemPhoController::class, 'getLogout'])->name('thempho.logout');
    Route::get('user/profile', [ThemeThemPhoController::class, 'profile'])->name('thempho.profile');
    Route::get('user/bookmark', [ThemeThemPhoController::class, 'bookmark'])->name('thempho.bookmark');
    Route::get('user/history', [ThemeThemPhoController::class, 'history'])->name('thempho.history');
    Route::get('auth/google/callback', [ThemeThemPhoController::class, 'loginCallback']);
    Route::get('auth/google/get-google-sign-in-url', [ThemeThemPhoController::class, 'getGoogleSignInUrl'])->name('loginGoogle');

    Route::get(setting('site_routes_category', '/the-loai/{category}'), [ThemeThemPhoController::class, 'getMovieOfCategory'])
        ->where(['category' => '.+', 'id' => '[0-9]+'])
        ->name('categories.movies.index');

    Route::get(setting('site_routes_region', '/quoc-gia/{region}'), [ThemeThemPhoController::class, 'getMovieOfRegion'])
        ->where(['region' => '.+', 'id' => '[0-9]+'])
        ->name('regions.movies.index');

    Route::get(setting('site_routes_tag', '/tu-khoa/{tag}'), [ThemeThemPhoController::class, 'getMovieOfTag'])
        ->where(['tag' => '.+', 'id' => '[0-9]+'])
        ->name('tags.movies.index');

    Route::get(setting('site_routes_types', '/danh-sach/{type}'), [ThemeThemPhoController::class, 'getMovieOfType'])
        ->where(['type' => '.+', 'id' => '[0-9]+'])
        ->name('types.movies.index');

    Route::get(setting('site_routes_actors', '/dien-vien/{actor}'), [ThemeThemPhoController::class, 'getMovieOfActor'])
        ->where(['actor' => '.+', 'id' => '[0-9]+'])
        ->name('actors.movies.index');

    Route::get(setting('site_routes_directors', '/dao-dien/{director}'), [ThemeThemPhoController::class, 'getMovieOfDirector'])
        ->where(['director' => '.+', 'id' => '[0-9]+'])
        ->name('directors.movies.index');

    Route::get(setting('site_routes_episode', '/phim/{movie}/{episode}-{id}'), [ThemeThemPhoController::class, 'getEpisode'])
        ->where(['movie' => '.+', 'movie_id' => '[0-9]+', 'episode' => '.+', 'id' => '[0-9]+'])
        ->name('episodes.show');

    Route::post(sprintf('/%s/{movie}/{episode}/report', config('ophim.routes.movie', 'phim')), [ThemeThemPhoController::class, 'reportEpisode'])->name('episodes.report');
    Route::post(sprintf('/%s/{movie}/rate', config('ophim.routes.movie', 'phim')), [ThemeThemPhoController::class, 'rateMovie'])->name('movie.rating');

    Route::get(setting('site_routes_movie', '/phim/{movie}'), [ThemeThemPhoController::class, 'getMovieOverview'])
        ->where(['movie' => '.+', 'id' => '[0-9]+'])
        ->name('movies.show');

    Route::post('auth/login', [ThemeThemPhoController::class, 'login'])->name('login');
    Route::post('auth/register', [ThemeThemPhoController::class, 'register'])->name('register');
    Route::post('binh-luan', [ThemeThemPhoController::class, 'comment'])->name('thempho.comment');
    Route::post('theo-doi', [ThemeThemPhoController::class, 'follow'])->name('thempho.follow');
    Route::post('user/profile', [ThemeThemPhoController::class, 'updateProfile'])->name('thempho.profile.update');
    Route::post('user/change-password', [ThemeThemPhoController::class, 'updatePassword'])->name('thempho.changePassword.update');
});
