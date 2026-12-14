<?php

use App\Http\Controllers\Admin\ToolController as AdminToolController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

// Frontend Home, Legal Pages, Blog & Dynamic Sitemap
Route::get('/', [ToolController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [ToolController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [ToolController::class, 'llms'])->name('llms');
Route::get('/about-us', [ToolController::class, 'about'])->name('about');
Route::get('/contact', [ToolController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [ToolController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [ToolController::class, 'privacy'])->name('privacy');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Admin Panel (Yajra DataTables + CRUD)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tools', AdminToolController::class)->except(['show']);
    Route::get('conversions', [AdminToolController::class, 'conversions'])->name('conversions.index');
});

// Chunked Upload & Download
Route::post('/tools/{slug}/upload-chunk', [ToolController::class, 'uploadChunk'])->name('tools.upload-chunk');
Route::get('/tools/download/{uploadId}', [ToolController::class, 'download'])->name('tools.download');

// Dynamic Tool Pages (must be last)
Route::get('/{slug}', [ToolController::class, 'show'])->name('tools.show');
