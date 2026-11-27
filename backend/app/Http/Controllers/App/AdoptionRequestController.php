<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\AdoptionRequest;
use App\Http\Requests\AdoptionRequestRequest;
use App\Http\Resources\AdoptionRequestResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdoptionRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = AdoptionRequest::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AdoptionRequestResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(AdoptionRequestRequest $request): JsonResponse
    {
        $item = AdoptionRequest::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới yêu cầu nhận nuôi thành công.',
            'data' => new AdoptionRequestResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = AdoptionRequest::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AdoptionRequestResource($item),
        ]);
    }

    public function update(AdoptionRequestRequest $request, int $id): JsonResponse
    {
        $item = AdoptionRequest::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật yêu cầu nhận nuôi thành công.',
            'data' => new AdoptionRequestResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = AdoptionRequest::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa yêu cầu nhận nuôi thành công.',
        ]);
    }
}