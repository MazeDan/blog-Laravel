<?php

// routes/web.php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;

Route::get('/', [HomeController::class, 'index']);

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('categories', CategoryController::class)->only(['index', 'store']);
    Route::resource('posts', PostController::class)->only(['index', 'store']);
});


    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
