<?php

use App\Http\Controllers\Api\AdoptionPostController;
use App\Http\Controllers\Api\AdoptionRequestController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\HealthReminderController;
use App\Http\Controllers\Api\LostPetReportController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PetController;
use App\Http\Controllers\Api\PetHealthRecordController;
use App\Http\Controllers\Api\PetStoreCategoryController;
use App\Http\Controllers\Api\PetStoreController;
use App\Http\Controllers\Api\PetStoreReviewController;
use App\Http\Controllers\Api\PetStoreServiceController;
use App\Http\Controllers\Api\PostCategoryController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes
|--------------------------------------------------------------------------
*/

// Roles & Auth
Route::get('/roles', [AuthController::class, 'roles']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Users & Public Profiles
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{user}', [UserController::class, 'show']);
Route::get('/users/{user}/followers', [UserController::class, 'followers']);
Route::get('/users/{user}/following', [UserController::class, 'following']);
Route::get('/users/{user}/pets', [UserController::class, 'pets']);
Route::get('/users/{user}/posts', [UserController::class, 'posts']);

// Public Pet View
Route::get('/pets/public', [PetController::class, 'publicIndex']);
Route::get('/pets/{pet}', [PetController::class, 'show']);
Route::get('/pets/{pet}/images', [PetController::class, 'images']);

// Community Posts & Categories
Route::get('/post-categories', [PostCategoryController::class, 'index']);
Route::get('/post-categories/{category}', [PostCategoryController::class, 'show']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{post}', [PostController::class, 'show']);
Route::get('/posts/{post}/likes', [PostController::class, 'likes']);
Route::get('/posts/{post}/comments', [CommentController::class, 'index']);

// Lost Pets & Adoptions
Route::get('/lost-pets', [LostPetReportController::class, 'index']);
Route::get('/lost-pets/{report}', [LostPetReportController::class, 'show']);
Route::get('/adoptions', [AdoptionPostController::class, 'index']);
Route::get('/adoptions/{adoptionPost}', [AdoptionPostController::class, 'show']);

// Pet Stores, Categories, Services & Reviews
Route::get('/store-categories', [PetStoreCategoryController::class, 'index']);
Route::get('/store-categories/{category}', [PetStoreCategoryController::class, 'show']);
Route::get('/stores', [PetStoreController::class, 'index']);
Route::get('/stores/{store}', [PetStoreController::class, 'show']);
Route::get('/stores/{store}/services', [PetStoreServiceController::class, 'index']);
Route::get('/stores/{store}/reviews', [PetStoreReviewController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Protected API Routes (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    // Auth & Account
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::match(['put', 'patch'], '/auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('/auth/avatar', [AuthController::class, 'uploadAvatar']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Follow / Unfollow
    Route::post('/users/{user}/follow', [UserController::class, 'toggleFollow']);

    // My Pets & Pet Images
    Route::get('/pets', [PetController::class, 'index']);
    Route::post('/pets', [PetController::class, 'store']);
    Route::match(['put', 'patch'], '/pets/{pet}', [PetController::class, 'update']);
    Route::delete('/pets/{pet}', [PetController::class, 'destroy']);
    Route::post('/pets/{pet}/images', [PetController::class, 'storeImage']);
    Route::delete('/pets/{pet}/images/{image}', [PetController::class, 'destroyImage']);

    // Pet Health Records
    Route::get('/pets/{pet}/health-records', [PetHealthRecordController::class, 'index']);
    Route::post('/pets/{pet}/health-records', [PetHealthRecordController::class, 'store']);
    Route::get('/health-records/{record}', [PetHealthRecordController::class, 'show']);
    Route::match(['put', 'patch'], '/health-records/{record}', [PetHealthRecordController::class, 'update']);
    Route::delete('/health-records/{record}', [PetHealthRecordController::class, 'destroy']);

    // Health Reminders
    Route::get('/health-reminders', [HealthReminderController::class, 'index']);
    Route::post('/health-reminders', [HealthReminderController::class, 'store']);
    Route::get('/health-reminders/{reminder}', [HealthReminderController::class, 'show']);
    Route::match(['put', 'patch'], '/health-reminders/{reminder}', [HealthReminderController::class, 'update']);
    Route::patch('/health-reminders/{reminder}/status', [HealthReminderController::class, 'updateStatus']);
    Route::delete('/health-reminders/{reminder}', [HealthReminderController::class, 'destroy']);

    // Community Posts, Likes & Comments
    Route::post('/posts', [PostController::class, 'store']);
    Route::match(['put', 'patch'], '/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::post('/posts/{post}/like', [PostController::class, 'toggleLike']);

    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);
    Route::match(['put', 'patch'], '/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    // Lost Pet Reports
    Route::post('/lost-pets', [LostPetReportController::class, 'store']);
    Route::match(['put', 'patch'], '/lost-pets/{report}', [LostPetReportController::class, 'update']);
    Route::patch('/lost-pets/{report}/status', [LostPetReportController::class, 'updateStatus']);
    Route::delete('/lost-pets/{report}', [LostPetReportController::class, 'destroy']);

    // Adoption Posts & Adoption Requests
    Route::post('/adoptions', [AdoptionPostController::class, 'store']);
    Route::match(['put', 'patch'], '/adoptions/{adoptionPost}', [AdoptionPostController::class, 'update']);
    Route::patch('/adoptions/{adoptionPost}/status', [AdoptionPostController::class, 'updateStatus']);
    Route::delete('/adoptions/{adoptionPost}', [AdoptionPostController::class, 'destroy']);

    Route::get('/my-adoption-requests', [AdoptionRequestController::class, 'myRequests']);
    Route::get('/adoptions/{adoptionPost}/requests', [AdoptionRequestController::class, 'indexByPost']);
    Route::post('/adoptions/{adoptionPost}/requests', [AdoptionRequestController::class, 'store']);
    Route::patch('/adoption-requests/{adoptionRequest}/status', [AdoptionRequestController::class, 'updateStatus']);

    // Chat Conversations & Messages
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::post('/conversations', [ConversationController::class, 'store']);
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
    Route::post('/conversations/{conversation}/read', [ConversationController::class, 'markAsRead']);

    Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index']);
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);
    Route::delete('/messages/{message}', [MessageController::class, 'destroy']);

    // Notifications
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy']);

    // Violation Reports
    Route::get('/reports/my', [ReportController::class, 'myReports']);
    Route::post('/reports', [ReportController::class, 'store']);

    // Pet Stores Management & Reviews
    Route::get('/my-stores', [PetStoreController::class, 'myStores']);
    Route::post('/stores', [PetStoreController::class, 'store']);
    Route::match(['put', 'patch'], '/stores/{store}', [PetStoreController::class, 'update']);
    Route::delete('/stores/{store}', [PetStoreController::class, 'destroy']);
    Route::post('/stores/{store}/images', [PetStoreController::class, 'storeImage']);
    Route::delete('/stores/{store}/images/{image}', [PetStoreController::class, 'destroyImage']);

    Route::post('/stores/{store}/services', [PetStoreServiceController::class, 'store']);
    Route::match(['put', 'patch'], '/store-services/{service}', [PetStoreServiceController::class, 'update']);
    Route::delete('/store-services/{service}', [PetStoreServiceController::class, 'destroy']);

    Route::post('/stores/{store}/reviews', [PetStoreReviewController::class, 'store']);
    Route::match(['put', 'patch'], '/store-reviews/{review}', [PetStoreReviewController::class, 'update']);
    Route::delete('/store-reviews/{review}', [PetStoreReviewController::class, 'destroy']);

    // Generic Upload
    Route::post('/uploads', [UploadController::class, 'store']);
});
