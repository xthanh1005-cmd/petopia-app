<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetImage;
use App\Http\Requests\PetImageRequest;
use App\Http\Resources\PetImageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetImage::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetImageResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetImageRequest $request): JsonResponse
    {
        $item = PetImage::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới hình ảnh thú cưng thành công.',
            'data' => new PetImageResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetImage::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetImageResource($item),
        ]);
    }

    public function update(PetImageRequest $request, int $id): JsonResponse
    {
        $item = PetImage::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật hình ảnh thú cưng thành công.',
            'data' => new PetImageResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetImage::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa hình ảnh thú cưng thành công.',
        ]);
    }
}