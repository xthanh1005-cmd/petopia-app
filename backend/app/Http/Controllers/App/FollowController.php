<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Follow;
use App\Http\Requests\FollowRequest;
use App\Http\Resources\FollowResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Follow::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => FollowResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(FollowRequest $request): JsonResponse
    {
        $item = Follow::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới theo dõi thành công.',
            'data' => new FollowResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Follow::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new FollowResource($item),
        ]);
    }

    public function update(FollowRequest $request, int $id): JsonResponse
    {
        $item = Follow::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật theo dõi thành công.',
            'data' => new FollowResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Follow::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa theo dõi thành công.',
        ]);
    }
}