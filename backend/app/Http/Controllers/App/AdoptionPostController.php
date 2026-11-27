<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\AdoptionPost;
use App\Http\Requests\AdoptionPostRequest;
use App\Http\Resources\AdoptionPostResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdoptionPostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = AdoptionPost::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AdoptionPostResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(AdoptionPostRequest $request): JsonResponse
    {
        $item = AdoptionPost::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới bài viết nhận nuôi thành công.',
            'data' => new AdoptionPostResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = AdoptionPost::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AdoptionPostResource($item),
        ]);
    }

    public function update(AdoptionPostRequest $request, int $id): JsonResponse
    {
        $item = AdoptionPost::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật bài viết nhận nuôi thành công.',
            'data' => new AdoptionPostResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = AdoptionPost::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa bài viết nhận nuôi thành công.',
        ]);
    }
}