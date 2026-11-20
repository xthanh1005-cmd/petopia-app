<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PostImage;
use App\Http\Requests\PostImageRequest;
use App\Http\Resources\PostImageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PostImage::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PostImageResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PostImageRequest $request): JsonResponse
    {
        $item = PostImage::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PostImage thành công.',
            'data' => new PostImageResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PostImage::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PostImageResource($item),
        ]);
    }

    public function update(PostImageRequest $request, int $id): JsonResponse
    {
        $item = PostImage::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PostImage thành công.',
            'data' => new PostImageResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PostImage::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PostImage thành công.',
        ]);
    }
}