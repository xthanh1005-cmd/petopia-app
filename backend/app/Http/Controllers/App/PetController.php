<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Pet;
use App\Http\Requests\PetRequest;
use App\Http\Resources\PetResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Pet::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetRequest $request): JsonResponse
    {
        $item = Pet::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới thú cưng thành công.',
            'data' => new PetResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Pet::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetResource($item),
        ]);
    }

    public function update(PetRequest $request, int $id): JsonResponse
    {
        $item = Pet::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thú cưng thành công.',
            'data' => new PetResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Pet::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa thú cưng thành công.',
        ]);
    }
}