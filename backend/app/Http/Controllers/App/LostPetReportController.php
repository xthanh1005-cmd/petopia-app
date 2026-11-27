<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\LostPetReport;
use App\Http\Requests\LostPetReportRequest;
use App\Http\Resources\LostPetReportResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LostPetReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = LostPetReport::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => LostPetReportResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(LostPetReportRequest $request): JsonResponse
    {
        $item = LostPetReport::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới báo cáo thú cưng thất lạc thành công.',
            'data' => new LostPetReportResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = LostPetReport::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new LostPetReportResource($item),
        ]);
    }

    public function update(LostPetReportRequest $request, int $id): JsonResponse
    {
        $item = LostPetReport::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật báo cáo thú cưng thất lạc thành công.',
            'data' => new LostPetReportResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = LostPetReport::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa báo cáo thú cưng thất lạc thành công.',
        ]);
    }
}