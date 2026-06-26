<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ServiceController;

Route::get('/',[HomeController::class,'index']); 
Route::get('/contact',[ContactController::class,'index']);
Route::get('/articles',[ArticleController::class,'index'])->name('articles');
Route::get('/articles/{id}',[ArticleController::class,'show'])->name('articles.show');
Route::get('/services', [ServiceController::class, 'index'])->name('services'); 
Route::get('/services/{id}',[ServiceController::class,'show'])->name('services.show');

Route::get('/home', function () {
    return view('pages.home');
});

Route::get('/about', function () {
    return view('pages.about');
});

// Admin Authentication Routes
use App\Http\Controllers\AuthController;

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

Route::middleware(['admin.auth'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    Route::get('/admin/profile', [\App\Http\Controllers\CompanyProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/admin/profile', [\App\Http\Controllers\CompanyProfileController::class, 'update'])->name('admin.profile.update');
    
    Route::get('/admin/articles/report/pdf', [\App\Http\Controllers\AdminArticleController::class, 'exportPdf'])->name('admin.articles.pdf');
    Route::resource('/admin/articles', \App\Http\Controllers\AdminArticleController::class)->names([
        'index' => 'admin.articles.index',
        'create' => 'admin.articles.create',
        'store' => 'admin.articles.store',
        'edit' => 'admin.articles.edit',
        'update' => 'admin.articles.update',
        'destroy' => 'admin.articles.destroy',
    ])->except(['show']);

    Route::resource('/admin/services', \App\Http\Controllers\AdminServiceController::class)->names([
        'index' => 'admin.services.index',
        'create' => 'admin.services.create',
        'store' => 'admin.services.store',
        'edit' => 'admin.services.edit',
        'update' => 'admin.services.update',
        'destroy' => 'admin.services.destroy',
    ])->except(['show']);


    
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});