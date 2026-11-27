<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetStoreCategory;
use App\Http\Requests\PetStoreCategoryRequest;
use App\Http\Resources\PetStoreCategoryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetStoreCategory::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetStoreCategoryResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetStoreCategoryRequest $request): JsonResponse
    {
        $item = PetStoreCategory::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới danh mục cửa hàng thú cưng  thành công.',
            'data' => new PetStoreCategoryResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetStoreCategory::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetStoreCategoryResource($item),
        ]);
    }

    public function update(PetStoreCategoryRequest $request, int $id): JsonResponse
    {
        $item = PetStoreCategory::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PetStoreCategory thành công.',
            'data' => new PetStoreCategoryResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetStoreCategory::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PetStoreCategory thành công.',
        ]);
    }
}