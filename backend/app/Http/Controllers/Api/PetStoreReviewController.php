<?php

namespace App\Http\Controllers\Api;

use App\Models\PetStore;
use App\Models\PetStoreReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreReviewController extends ApiController
{
    public function index(PetStore $store, Request $request): JsonResponse
    {
        $reviews = $store->reviews()
            ->where('status', 'active')
            ->with('user:id,full_name,avatar')
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($reviews);
    }

    public function store(Request $request, PetStore $store): JsonResponse
    {
        $me = $request->user();

        if ($store->status !== 'approved') {
            return $this->error('Chỉ có thể đánh giá cửa hàng đã được duyệt.', 422);
        }

        if ($store->owner_id === $me->id) {
            return $this->error('Chủ cửa hàng không thể tự đánh giá cửa hàng của mình.', 422);
        }

        $alreadyReviewed = PetStoreReview::where('pet_store_id', $store->id)
            ->where('user_id', $me->id)
            ->where('status', 'active')
            ->exists();

        if ($alreadyReviewed) {
            return $this->error('Bạn đã đánh giá cửa hàng này rồi.', 422);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['nullable', 'string'],
        ]);

        $review = PetStoreReview::create([
            'pet_store_id' => $store->id,
            'user_id' => $me->id,
            'rating' => $validated['rating'],
            'content' => $validated['content'] ?? null,
            'status' => 'active',
        ]);

        $review->load('user:id,full_name,avatar');

        $this->notifyUser(
            $store->owner_id,
            'store_review',
            'Đánh giá cửa hàng mới',
            "{$me->full_name} đã đánh giá {$validated['rating']} sao cho {$store->name}.",
            ['store_id' => $store->id, 'review_id' => $review->id]
        );

        return $this->success($review, 'Đã gửi đánh giá cửa hàng.', 201);
    }

    public function update(Request $request, PetStoreReview $review): JsonResponse
    {
        if ($review->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền chỉnh sửa đánh giá này.', 403);
        }

        $validated = $request->validate([
            'rating' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'content' => ['nullable', 'string'],
        ]);

        $review->update($validated);
        $review->load('user:id,full_name,avatar');

        return $this->success($review, 'Cập nhật đánh giá thành công.');
    }

    public function destroy(Request $request, PetStoreReview $review): JsonResponse
    {
        if ($review->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa đánh giá này.', 403);
        }

        $review->delete();

        return $this->success(null, 'Đã xóa đánh giá.');
    }
}
