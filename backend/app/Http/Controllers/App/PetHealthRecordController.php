<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\PetHealthRecord;
use App\Http\Requests\PetHealthRecordRequest;
use App\Http\Resources\PetHealthRecordResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetHealthRecordController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = PetHealthRecord::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PetHealthRecordResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(PetHealthRecordRequest $request): JsonResponse
    {
        $item = PetHealthRecord::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới hồ sơ sức khỏe thú cưng thành công.',
            'data' => new PetHealthRecordResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = PetHealthRecord::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PetHealthRecordResource($item),
        ]);
    }

    public function update(PetHealthRecordRequest $request, int $id): JsonResponse
    {
        $item = PetHealthRecord::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật hồ sơ sức khỏe thú cưng thành công.',
            'data' => new PetHealthRecordResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = PetHealthRecord::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa hồ sơ sức khỏe thú cưng thành công.',
        ]);
    }
}