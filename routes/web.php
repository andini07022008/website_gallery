<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\Admin\CommentManagementController;

// Home page
Route::get('/', function () {
    $featuredGalleries = \App\Models\Gallery::where('is_featured', true)
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();
    
    return view('welcome', compact('featuredGalleries'));
})->name('home');

// Public Gallery routes (read only)
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');

// Public interaction routes
Route::post('/gallery/{gallery}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::post('/gallery/{gallery}/like', [LikeController::class, 'toggle'])->name('likes.toggle');

// Reply routes
Route::post('/comments/{comment}/replies', [ReplyController::class, 'store'])->name('replies.store');

// Share routes
Route::get('/gallery/{gallery}/share/{platform}', [ShareController::class, 'share'])->name('gallery.share');

// Admin Authentication routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    // Admin Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
    
    // Admin Gallery Management (protected)
    Route::middleware('admin')->group(function () {
        Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::get('/gallery/{gallery}/edit', [GalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
        
        // Admin Comment Management
        Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        
        // Admin Reply Management
        Route::post('/replies/{reply}/approve', [ReplyController::class, 'approve'])->name('replies.approve');
        Route::delete('/replies/{reply}', [ReplyController::class, 'destroy'])->name('replies.destroy');
        
        // Comment Management
        Route::get('/comments', [CommentManagementController::class, 'index'])->name('admin.comments.index');
    });
});

// Additional pages
Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/agenda', function () {
    return view('agenda');
})->name('agenda');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');
