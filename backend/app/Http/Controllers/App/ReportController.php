<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Report;
use App\Http\Requests\ReportRequest;
use App\Http\Resources\ReportResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Report::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ReportResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(ReportRequest $request): JsonResponse
    {
        $item = Report::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới Report thành công.',
            'data' => new ReportResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Report::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ReportResource($item),
        ]);
    }

    public function update(ReportRequest $request, int $id): JsonResponse
    {
        $item = Report::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Report thành công.',
            'data' => new ReportResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Report::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa Report thành công.',
        ]);
    }
}