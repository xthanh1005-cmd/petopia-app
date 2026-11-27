<?php

use App\Http\Controllers\Admin\AdminAdoptionController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCommentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLostPetController;
use App\Http\Controllers\Admin\AdminPetController;
use App\Http\Controllers\Admin\AdminPostCategoryController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminStoreCategoryController;
use App\Http\Controllers\Admin\AdminStoreController;
use App\Http\Controllers\Admin\AdminStoreReviewController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Middleware\EnsureAdminAccess;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', EnsureAdminAccess::class])->group(function () {
        // Tổng quan
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Quản lý cộng đồng
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');

        Route::get('/pets', [AdminPetController::class, 'index'])->name('pets.index');
        Route::get('/pets/{pet}', [AdminPetController::class, 'show'])->name('pets.show');
        Route::post('/pets/{pet}/lost-report', [AdminPetController::class, 'publishLostReport'])->name('pets.lost-report');
        Route::patch('/pets/{pet}/status', [AdminPetController::class, 'updateStatus'])->name('pets.status');

        Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
        Route::get('/posts/{post}', [AdminPostController::class, 'show'])->name('posts.show');
        Route::patch('/posts/{post}/status', [AdminPostController::class, 'updateStatus'])->name('posts.status');
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');

        Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::patch('/comments/{comment}/status', [AdminCommentController::class, 'updateStatus'])->name('comments.status');
        Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

        // Quản lý dịch vụ
        Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
        Route::get('/stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
        Route::patch('/stores/{store}/status', [AdminStoreController::class, 'updateStatus'])->name('stores.status');

        Route::get('/store-reviews', [AdminStoreReviewController::class, 'index'])->name('store-reviews.index');
        Route::patch('/store-reviews/{review}/status', [AdminStoreReviewController::class, 'updateStatus'])->name('store-reviews.status');

        // Hoạt động cộng đồng
        Route::get('/lost-pets', [AdminLostPetController::class, 'index'])->name('lost-pets.index');
        Route::get('/lost-pets/{report}', [AdminLostPetController::class, 'show'])->name('lost-pets.show');
        Route::patch('/lost-pets/{report}/status', [AdminLostPetController::class, 'updateStatus'])->name('lost-pets.status');

        Route::get('/adoptions', [AdminAdoptionController::class, 'index'])->name('adoptions.index');
        Route::get('/adoptions/posts/{post}', [AdminAdoptionController::class, 'showPost'])->name('adoptions.posts.show');
        Route::patch('/adoptions/posts/{post}/status', [AdminAdoptionController::class, 'updatePostStatus'])->name('adoptions.posts.status');
        Route::patch('/adoptions/requests/{adoptionRequest}/intervene', [AdminAdoptionController::class, 'interveneRequest'])->name('adoptions.requests.intervene');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::patch('/reports/{report}/handle', [AdminReportController::class, 'handle'])->name('reports.handle');

        // Chỉ Quản trị viên (Admin)
        Route::middleware(EnsureSuperAdmin::class)->group(function () {
            Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');

            Route::get('/post-categories', [AdminPostCategoryController::class, 'index'])->name('post-categories.index');
            Route::post('/post-categories', [AdminPostCategoryController::class, 'store'])->name('post-categories.store');
            Route::patch('/post-categories/{category}', [AdminPostCategoryController::class, 'update'])->name('post-categories.update');

            Route::get('/store-categories', [AdminStoreCategoryController::class, 'index'])->name('store-categories.index');
            Route::post('/store-categories', [AdminStoreCategoryController::class, 'store'])->name('store-categories.store');
            Route::patch('/store-categories/{category}', [AdminStoreCategoryController::class, 'update'])->name('store-categories.update');
        });
    });
});
