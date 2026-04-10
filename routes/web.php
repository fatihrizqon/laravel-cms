<?php

use App\Enum\RolesEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\DashboardController;

// ============================================================
// CMS Admin Controllers
// ============================================================
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\TagController;
use App\Http\Controllers\Dashboard\MediaController;
use App\Http\Controllers\Dashboard\SiteSettingController;

// ============================================================
// Public Controllers
// ============================================================
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\RobotsController;

// ============================================================
// SEO: robots.txt & sitemap.xml (no auth, no middleware)
// ============================================================
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// ============================================================
// Public Frontend (no auth required)
// ============================================================
Route::get('/', [BlogController::class, 'index'])->name('public.home');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('public.blog.show');
Route::get('/category/{slug}', [BlogController::class, 'category'])->name('public.category.show');
Route::get('/tag/{slug}', [BlogController::class, 'tag'])->name('public.tag.show');
Route::get('/pages/{slug}', [PageController::class, 'show'])->name('public.pages.show');

// ============================================================
// Admin Dashboard (auth required)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->group(function () {

        // Dashboard home
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ── User Management ────────────────────────────────
        Route::resource('users', UserController::class);
        Route::put('users/{user}/lock',   [UserController::class, 'lock'])->name('users.lock');
        Route::put('users/{user}/unlock', [UserController::class, 'unlock'])->name('users.unlock');
        Route::get('export/users',  [UserController::class, 'export'])->name('users.export');
        Route::post('import/users', [UserController::class, 'import'])->name('users.import');

        // ── CMS: Posts ─────────────────────────────────────
        Route::prefix('cms')->name('cms.')->group(function () {

            // Posts
            Route::resource('posts', PostController::class);
            Route::get('posts',         [PostController::class, 'index'])->name('posts.index');
            Route::get('posts/create',  [PostController::class, 'create'])->name('posts.create');
            Route::post('posts',        [PostController::class, 'store'])->name('posts.store');
            Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
            Route::put('posts/{post}',  [PostController::class, 'update'])->name('posts.update');
            Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

            // Categories
            Route::get('categories',              [CategoryController::class, 'index'])->name('categories.index');
            Route::get('categories/create',       [CategoryController::class, 'create'])->name('categories.create');
            Route::post('categories',             [CategoryController::class, 'store'])->name('categories.store');
            Route::get('categories/{category}/edit',    [CategoryController::class, 'edit'])->name('categories.edit');
            Route::put('categories/{category}',   [CategoryController::class, 'update'])->name('categories.update');
            Route::delete('categories/{category}',[CategoryController::class, 'destroy'])->name('categories.destroy');

            // Tags
            Route::get('tags',            [TagController::class, 'index'])->name('tags.index');
            Route::get('tags/create',     [TagController::class, 'create'])->name('tags.create');
            Route::post('tags',           [TagController::class, 'store'])->name('tags.store');
            Route::get('tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
            Route::put('tags/{tag}',      [TagController::class, 'update'])->name('tags.update');
            Route::delete('tags/{tag}',   [TagController::class, 'destroy'])->name('tags.destroy');

            // Media Library
            Route::get('media',              [MediaController::class, 'index'])->name('media.index');
            Route::get('media/create',       [MediaController::class, 'create'])->name('media.create');
            Route::post('media',             [MediaController::class, 'store'])->name('media.store');
            Route::get('media/{media}/edit', [MediaController::class, 'edit'])->name('media.edit');
            Route::put('media/{media}',      [MediaController::class, 'update'])->name('media.update');
            Route::delete('media/{media}',   [MediaController::class, 'destroy'])->name('media.destroy');
            Route::get('media/picker',       [MediaController::class, 'picker'])->name('media.picker');

            // Site Settings
            Route::get('settings',  [SiteSettingController::class, 'index'])->name('settings.index');
            Route::post('settings', [SiteSettingController::class, 'save'])->name('settings.save');
        });
    });

    // Profile & Notifications (existing)
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

// Notification AJAX routes (existing)
Route::post('/notifications/{id}/mark-read', function (Request $request, $id) {
    $model = $request->user()->unreadNotifications()->find($id);
    if ($model) $model->markAsRead();
    return response()->json(['status' => 'ok']);
})->name('notifications.mark-read')->middleware('auth');

Route::post('/notifications/mark-all-read', function (Request $request) {
    $request->user()->unreadNotifications->markAsRead();
    return response()->json(['status' => 'ok']);
})->name('notifications.mark-all-read')->middleware('auth');

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
