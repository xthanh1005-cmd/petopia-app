<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\UserRole;
use App\Http\Requests\UserRoleRequest;
use App\Http\Resources\UserRoleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = UserRole::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => UserRoleResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(UserRoleRequest $request): JsonResponse
    {
        $item = UserRole::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới UserRole thành công.',
            'data' => new UserRoleResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = UserRole::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new UserRoleResource($item),
        ]);
    }

    public function update(UserRoleRequest $request, int $id): JsonResponse
    {
        $item = UserRole::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật UserRole thành công.',
            'data' => new UserRoleResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = UserRole::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa UserRole thành công.',
        ]);
    }
}