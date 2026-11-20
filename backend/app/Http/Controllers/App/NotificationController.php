<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Notification;
use App\Http\Requests\NotificationRequest;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Notification::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => NotificationResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(NotificationRequest $request): JsonResponse
    {
        $item = Notification::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới Notification thành công.',
            'data' => new NotificationResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Notification::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new NotificationResource($item),
        ]);
    }

    public function update(NotificationRequest $request, int $id): JsonResponse
    {
        $item = Notification::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật Notification thành công.',
            'data' => new NotificationResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Notification::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa Notification thành công.',
        ]);
    }
}