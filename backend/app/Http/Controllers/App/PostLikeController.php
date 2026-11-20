<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PostLike;
use App\Http\Requests\PostLikeRequest;
use App\Http\Resources\PostLikeResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostLikeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PostLike::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PostLikeResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PostLikeRequest $request): JsonResponse
    {
        $item = PostLike::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PostLike thành công.',
            'data' => new PostLikeResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PostLike::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PostLikeResource($item),
        ]);
    }

    public function update(PostLikeRequest $request, int $id): JsonResponse
    {
        $item = PostLike::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PostLike thành công.',
            'data' => new PostLikeResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PostLike::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PostLike thành công.',
        ]);
    }
}