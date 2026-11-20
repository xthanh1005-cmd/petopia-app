<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = User::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => UserResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(UserRequest $request): JsonResponse
    {
        $item = User::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới User thành công.',
            'data' => new UserResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = User::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new UserResource($item),
        ]);
    }

    public function update(UserRequest $request, int $id): JsonResponse
    {
        $item = User::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật User thành công.',
            'data' => new UserResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = User::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa User thành công.',
        ]);
    }
}