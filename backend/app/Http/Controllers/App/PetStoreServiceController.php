<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetStoreService;
use App\Http\Requests\PetStoreServiceRequest;
use App\Http\Resources\PetStoreServiceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetStoreService::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetStoreServiceResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetStoreServiceRequest $request): JsonResponse
    {
        $item = PetStoreService::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PetStoreService thành công.',
            'data' => new PetStoreServiceResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetStoreService::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetStoreServiceResource($item),
        ]);
    }

    public function update(PetStoreServiceRequest $request, int $id): JsonResponse
    {
        $item = PetStoreService::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PetStoreService thành công.',
            'data' => new PetStoreServiceResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetStoreService::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PetStoreService thành công.',
        ]);
    }
}