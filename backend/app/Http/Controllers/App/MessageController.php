<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Message;
use App\Http\Requests\MessageRequest;
use App\Http\Resources\MessageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Message::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => MessageResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(MessageRequest $request): JsonResponse
    {
        $item = Message::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới tin nhắn thành công.',
            'data' => new MessageResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Message::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new MessageResource($item),
        ]);
    }

    public function update(MessageRequest $request, int $id): JsonResponse
    {
        $item = Message::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật tin nhắn thành công.',
            'data' => new MessageResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Message::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa tin nhắn thành công.',
        ]);
    }
}