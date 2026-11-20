<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PostCategory;
use App\Http\Requests\PostCategoryRequest;
use App\Http\Resources\PostCategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PostCategory::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PostCategoryResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PostCategoryRequest $request): JsonResponse
    {
        $item = PostCategory::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PostCategory thành công.',
            'data' => new PostCategoryResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PostCategory::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PostCategoryResource($item),
        ]);
    }

    public function update(PostCategoryRequest $request, int $id): JsonResponse
    {
        $item = PostCategory::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PostCategory thành công.',
            'data' => new PostCategoryResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PostCategory::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PostCategory thành công.',
        ]);
    }
}