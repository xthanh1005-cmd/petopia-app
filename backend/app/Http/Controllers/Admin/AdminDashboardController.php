<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\AdoptionPost;
use App\Models\AdoptionRequest;
use App\Models\Comment;
use App\Models\LostPetReport;
use App\Models\Pet;
use App\Models\PetStore;
use App\Models\PetStoreReview;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users_total' => User::count(),
            'users_active' => User::where('status', 'active')->count(),
            'users_blocked' => User::where('status', 'blocked')->count(),
            'pets_total' => Pet::count(),
            'pets_dogs' => Pet::where('species', 'Chó')->count(),
            'pets_cats' => Pet::where('species', 'Mèo')->count(),
            'posts_total' => Post::count(),
            'posts_pending' => Post::where('status', 'pending')->count(),
            'comments_total' => Comment::count(),
            'comments_hidden' => Comment::where('status', 'hidden')->count(),
            'stores_total' => PetStore::count(),
            'stores_pending' => PetStore::where('status', 'pending')->count(),
            'stores_approved' => PetStore::where('status', 'approved')->count(),
            'reviews_total' => PetStoreReview::count(),
            'reports_pending' => Report::where('status', 'pending')->count(),
            'reports_resolved' => Report::where('status', 'resolved')->count(),
            'lost_active' => LostPetReport::where('status', 'lost')->count(),
            'lost_found' => LostPetReport::where('status', 'found')->count(),
            'adoption_available' => AdoptionPost::where('status', 'available')->count(),
            'adoption_requests_pending' => AdoptionRequest::where('status', 'pending')->count(),
        ];

        $pendingStores = PetStore::with(['owner', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingReports = Report::with(['reporter'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $activeLostPets = LostPetReport::with(['user', 'pet'])
            ->where('status', 'lost')
            ->latest('lost_date')
            ->take(5)
            ->get();

        $recentLogs = AdminActivityLog::with('admin')
            ->latest('created_at')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingStores',
            'pendingReports',
            'activeLostPets',
            'recentLogs'
        ));
    }
}
