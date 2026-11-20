<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Role;
use App\Http\Requests\RoleRequest;
use App\Http\Resources\RoleResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Role::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => RoleResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $item = Role::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới Role thành công.',
            'data' => new RoleResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Role::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new RoleResource($item),
        ]);
    }

    public function update(RoleRequest $request, int $id): JsonResponse
    {
        $item = Role::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Role thành công.',
            'data' => new RoleResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Role::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa Role thành công.',
        ]);
    }
}