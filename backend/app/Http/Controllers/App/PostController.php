<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Post;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Post::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PostResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PostRequest $request): JsonResponse
    {
        $item = Post::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới Post thành công.',
            'data' => new PostResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Post::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PostResource($item),
        ]);
    }

    public function update(PostRequest $request, int $id): JsonResponse
    {
        $item = Post::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Post thành công.',
            'data' => new PostResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Post::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa Post thành công.',
        ]);
    }
}