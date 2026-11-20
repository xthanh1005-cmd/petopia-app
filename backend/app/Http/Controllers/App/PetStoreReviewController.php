<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetStoreReview;
use App\Http\Requests\PetStoreReviewRequest;
use App\Http\Resources\PetStoreReviewResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreReviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetStoreReview::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetStoreReviewResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetStoreReviewRequest $request): JsonResponse
    {
        $item = PetStoreReview::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PetStoreReview thành công.',
            'data' => new PetStoreReviewResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetStoreReview::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetStoreReviewResource($item),
        ]);
    }

    public function update(PetStoreReviewRequest $request, int $id): JsonResponse
    {
        $item = PetStoreReview::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PetStoreReview thành công.',
            'data' => new PetStoreReviewResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetStoreReview::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PetStoreReview thành công.',
        ]);
    }
}