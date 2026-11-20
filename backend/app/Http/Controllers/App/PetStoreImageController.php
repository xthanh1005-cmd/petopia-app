<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetStoreImage;
use App\Http\Requests\PetStoreImageRequest;
use App\Http\Resources\PetStoreImageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetStoreImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetStoreImage::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetStoreImageResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetStoreImageRequest $request): JsonResponse
    {
        $item = PetStoreImage::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới PetStoreImage thành công.',
            'data' => new PetStoreImageResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetStoreImage::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetStoreImageResource($item),
        ]);
    }

    public function update(PetStoreImageRequest $request, int $id): JsonResponse
    {
        $item = PetStoreImage::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật PetStoreImage thành công.',
            'data' => new PetStoreImageResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetStoreImage::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa PetStoreImage thành công.',
        ]);
    }
}