<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Comment;
use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Comment::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => CommentResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(CommentRequest $request): JsonResponse
    {
        $item = Comment::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới bình luận thành công.',
            'data' => new CommentResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Comment::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new CommentResource($item),
        ]);
    }

    public function update(CommentRequest $request, int $id): JsonResponse
    {
        $item = Comment::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật bình luận thành công.',
            'data' => new CommentResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Comment::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa bình luận thành công.',
        ]);
    }
}