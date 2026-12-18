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
        Route::get('/posts/trash', [AdminPostController::class, 'trash'])->name('posts.trash');
        Route::get('/posts/{post}', [AdminPostController::class, 'show'])->name('posts.show');
        Route::patch('/posts/{post}/status', [AdminPostController::class, 'updateStatus'])->name('posts.status');
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
        Route::patch('/posts/{id}/restore', [AdminPostController::class, 'restore'])->name('posts.restore');
        Route::delete('/posts/{id}/force', [AdminPostController::class, 'forceDelete'])->name('posts.force-delete');

        Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::get('/comments/trash', [AdminCommentController::class, 'trash'])->name('comments.trash');
        Route::patch('/comments/{comment}/status', [AdminCommentController::class, 'updateStatus'])->name('comments.status');
        Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
        Route::patch('/comments/{id}/restore', [AdminCommentController::class, 'restore'])->name('comments.restore');
        Route::delete('/comments/{id}/force', [AdminCommentController::class, 'forceDelete'])->name('comments.force-delete');

        // Quản lý dịch vụ
        Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
        Route::get('/stores/create', [AdminStoreController::class, 'create'])->name('stores.create');
        Route::post('/stores', [AdminStoreController::class, 'store'])->name('stores.store');
        Route::get('/stores/trash', [AdminStoreController::class, 'trash'])->name('stores.trash');
        Route::get('/stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
        Route::get('/stores/{store}/edit', [AdminStoreController::class, 'edit'])->name('stores.edit');
        Route::put('/stores/{store}', [AdminStoreController::class, 'update'])->name('stores.update');
        Route::patch('/stores/{store}/status', [AdminStoreController::class, 'updateStatus'])->name('stores.status');
        Route::delete('/stores/{store}', [AdminStoreController::class, 'destroy'])->name('stores.destroy');
        Route::patch('/stores/{id}/restore', [AdminStoreController::class, 'restore'])->name('stores.restore');
        Route::delete('/stores/{id}/force', [AdminStoreController::class, 'forceDelete'])->name('stores.force-delete');
        Route::patch('/stores/{store}/images/{image}/primary', [AdminStoreController::class, 'setPrimaryImage'])->name('stores.images.primary');
        Route::get('/stores/{store}/services/trash', [AdminStoreController::class, 'serviceTrash'])->name('stores.services.trash');
        Route::post('/stores/{store}/services', [AdminStoreController::class, 'storeService'])->name('stores.services.store');
        Route::put('/stores/{store}/services/{service}', [AdminStoreController::class, 'updateService'])->name('stores.services.update');
        Route::delete('/stores/{store}/services/{service}', [AdminStoreController::class, 'destroyService'])->name('stores.services.destroy');
        Route::patch('/stores/{store}/services/{service}/restore', [AdminStoreController::class, 'restoreService'])->name('stores.services.restore');
        Route::delete('/stores/{store}/services/{service}/force', [AdminStoreController::class, 'forceDeleteService'])->name('stores.services.force-delete');

        Route::get('/store-reviews', [AdminStoreReviewController::class, 'index'])->name('store-reviews.index');
        Route::patch('/store-reviews/{review}/status', [AdminStoreReviewController::class, 'updateStatus'])->name('store-reviews.status');

        // Hoạt động cộng đồng
        Route::get('/lost-pets', [AdminLostPetController::class, 'index'])->name('lost-pets.index');
        Route::get('/lost-pets/create', [AdminLostPetController::class, 'create'])->name('lost-pets.create');
        Route::post('/lost-pets', [AdminLostPetController::class, 'store'])->name('lost-pets.store');
        Route::get('/lost-pets/trash', [AdminLostPetController::class, 'trash'])->name('lost-pets.trash');
        Route::get('/lost-pets/{report}', [AdminLostPetController::class, 'show'])->name('lost-pets.show');
        Route::get('/lost-pets/{report}/edit', [AdminLostPetController::class, 'edit'])->name('lost-pets.edit');
        Route::put('/lost-pets/{report}', [AdminLostPetController::class, 'update'])->name('lost-pets.update');
        Route::patch('/lost-pets/{report}/status', [AdminLostPetController::class, 'updateStatus'])->name('lost-pets.status');
        Route::delete('/lost-pets/{report}', [AdminLostPetController::class, 'destroy'])->name('lost-pets.destroy');
        Route::patch('/lost-pets/{id}/restore', [AdminLostPetController::class, 'restore'])->name('lost-pets.restore');
        Route::delete('/lost-pets/{id}/force', [AdminLostPetController::class, 'forceDelete'])->name('lost-pets.force-delete');

        Route::get('/adoptions', [AdminAdoptionController::class, 'index'])->name('adoptions.index');
        Route::get('/adoptions/trash', [AdminAdoptionController::class, 'trash'])->name('adoptions.trash');
        Route::get('/adoptions/posts/create', [AdminAdoptionController::class, 'createPost'])->name('adoptions.posts.create');
        Route::post('/adoptions/posts', [AdminAdoptionController::class, 'storePost'])->name('adoptions.posts.store');
        Route::get('/adoptions/posts/{post}', [AdminAdoptionController::class, 'showPost'])->name('adoptions.posts.show');
        Route::get('/adoptions/posts/{post}/edit', [AdminAdoptionController::class, 'editPost'])->name('adoptions.posts.edit');
        Route::put('/adoptions/posts/{post}', [AdminAdoptionController::class, 'updatePost'])->name('adoptions.posts.update');
        Route::patch('/adoptions/posts/{post}/status', [AdminAdoptionController::class, 'updatePostStatus'])->name('adoptions.posts.status');
        Route::delete('/adoptions/posts/{post}', [AdminAdoptionController::class, 'destroyPost'])->name('adoptions.posts.destroy');
        Route::patch('/adoptions/posts/{id}/restore', [AdminAdoptionController::class, 'restorePost'])->name('adoptions.posts.restore');
        Route::delete('/adoptions/posts/{id}/force', [AdminAdoptionController::class, 'forceDeletePost'])->name('adoptions.posts.force-delete');
        Route::get('/adoptions/requests/{adoptionRequest}', [AdminAdoptionController::class, 'showRequest'])->name('adoptions.requests.show');
        Route::patch('/adoptions/requests/{adoptionRequest}/close', [AdminAdoptionController::class, 'closeRequest'])->name('adoptions.requests.close');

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
