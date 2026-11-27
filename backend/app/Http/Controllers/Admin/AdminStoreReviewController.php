<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PetStore;
use App\Models\PetStoreReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStoreReviewController extends Controller
{
    public function index(Request $request): View
    {
        $storeId = $request->get('pet_store_id');
        $search = trim((string) $request->get('q', ''));
        $rating = $request->get('rating');
        $status = $request->get('status');

        $selectedStore = null;
        $stores = null;
        $reviews = null;

        if ($storeId || $search !== '' || $rating || $status) {
            if ($storeId) {
                $selectedStore = PetStore::with(['owner', 'category'])
                    ->withCount('reviews')
                    ->withAvg('reviews', 'rating')
                    ->findOrFail($storeId);
            }

            $query = PetStoreReview::with(['store', 'user']);

            if ($storeId) {
                $query->where('pet_store_id', $storeId);
            }
            if ($search !== '') {
                $query->where('content', 'like', "%{$search}%");
            }
            if ($rating) {
                $query->where('rating', $rating);
            }
            if ($status) {
                $query->where('status', $status);
            }

            $reviews = $query->latest()->paginate(10)->withQueryString();
        } else {
            $stores = PetStore::has('reviews')
                ->with(['owner', 'category'])
                ->withCount([
                    'reviews',
                    'reviews as hidden_reviews_count' => fn ($q) => $q->where('status', 'hidden'),
                ])
                ->withAvg('reviews', 'rating')
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $allStores = PetStore::orderBy('name')->get(['id', 'name']);

        return view('admin.store_reviews.index', compact('stores', 'reviews', 'selectedStore', 'allStores'));
    }

    public function updateStatus(Request $request, PetStoreReview $review): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,hidden'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === 'hidden' && empty(trim((string) ($data['reason'] ?? '')))) {
            return back()->with('error', 'Vui lòng nhập lý do khi ẩn đánh giá vi phạm.');
        }

        $old = $review->status;
        $review->update(['status' => $data['status']]);

        AdminActivityLog::record(
            $data['status'] === 'hidden' ? 'Ẩn đánh giá cửa hàng' : 'Khôi phục đánh giá cửa hàng',
            'pet_store_review',
            $review->id,
            $data['reason'] ?? null,
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái đánh giá #{$review->id}.");
    }
}
