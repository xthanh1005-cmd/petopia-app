<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\HealthReminder;
use App\Http\Requests\HealthReminderRequest;
use App\Http\Resources\HealthReminderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HealthReminderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = HealthReminder::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => HealthReminderResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(HealthReminderRequest $request): JsonResponse
    {
        $item = HealthReminder::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới nhắc nhở sức khỏe thành công.',
            'data' => new HealthReminderResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = HealthReminder::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new HealthReminderResource($item),
        ]);
    }

    public function update(HealthReminderRequest $request, int $id): JsonResponse
    {
        $item = HealthReminder::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật nhắc nhở sức khỏe thành công.',
            'data' => new HealthReminderResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = HealthReminder::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa nhắc nhở sức khỏe thành công.',
        ]);
    }
}