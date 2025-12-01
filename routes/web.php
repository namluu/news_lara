<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\LoginController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ArticleController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/articles', function () {
    $articles = [
        [
            'id' => 1,
            'title' => 'Economy'
        ],
        [
            'id' => 2,
            'title' => 'Technical'
        ]
    ];
    return view('frontend/articles', ['articles' => $articles]);
});

Route::get('/articles/{id}', function ($id) {
    $articles = [
        [
            'id' => 1,
            'title' => 'Economy'
        ],
        [
            'id' => 2,
            'title' => 'Technical'
        ]
    ];
    $article = \Illuminate\Support\Arr::first($articles, fn ($article) => $article['id'] == $id);
    return view('frontend/article', ['article' => $article]);
})->name('article');

Route::prefix('/backend')->group(function() {
    Route::middleware('auth:admin')->group(function () {
        Route::get('/', [BackendController::class, 'index'])->name('backend');

        // CMS - Category
        Route::get('/cms/categories', [CategoryController::class, 'index'])->name('backend.category.index');
        Route::get('/cms/categories/create', [CategoryController::class, 'create'])->name('backend.category.create');
        Route::post('/cms/categories', [CategoryController::class, 'store'])->name('backend.category.store');
        Route::get('/cms/categories/edit/{id}', [CategoryController::class, 'edit'])->name('backend.category.edit');
        Route::put('/cms/categories/{id}', [CategoryController::class, 'update'])->name('backend.category.update');
        Route::delete('/cms/categories/{id}', [CategoryController::class, 'destroy'])->name('backend.category.destroy');

        // CMS - Article
        Route::get('/cms/articles', [ArticleController::class, 'index'])->name('backend.article.index');
        Route::get('/cms/articles/create', [ArticleController::class, 'create'])->name('backend.article.create');
        Route::post('/cms/articles', [ArticleController::class, 'store'])->name('backend.article.store');
        Route::get('/cms/articles/edit/{id}', [ArticleController::class, 'edit'])->name('backend.article.edit');
        Route::put('/cms/articles/{id}', [ArticleController::class, 'update'])->name('backend.article.update');
        Route::delete('/cms/articles/{id}', [ArticleController::class, 'destroy'])->name('backend.article.destroy');

        // Admin
        Route::get('/admins', [AdminController::class, 'index'])->name('backend.admin.index');
        Route::get('/admins/create', [AdminController::class, 'create'])->name('backend.admin.create');
        Route::post('/admins', [AdminController::class, 'store'])->name('backend.admin.store');
        Route::get('/admins/edit/{id}', [AdminController::class, 'edit'])->name('backend.admin.edit');
        Route::put('/admins/{id}', [AdminController::class, 'update'])->name('backend.admin.update');
        Route::delete('/admins/{id}', [AdminController::class, 'destroy'])->name('backend.admin.destroy');
    });

    // Login Routes
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'auth'])->name('login.auth');
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});
