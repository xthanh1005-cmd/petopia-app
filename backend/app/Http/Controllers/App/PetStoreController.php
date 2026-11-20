<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetStore;
use App\Http\Requests\PetStoreRequest;
use App\Http\Resources\PetStoreResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetStore::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetStoreResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetStoreRequest $request): JsonResponse
    {
        $item = PetStore::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PetStore thành công.',
            'data' => new PetStoreResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetStore::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetStoreResource($item),
        ]);
    }

    public function update(PetStoreRequest $request, int $id): JsonResponse
    {
        $item = PetStore::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PetStore thành công.',
            'data' => new PetStoreResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetStore::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PetStore thành công.',
        ]);
    }
}