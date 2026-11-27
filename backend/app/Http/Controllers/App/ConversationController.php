<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\Conversation;
use App\Http\Requests\ConversationRequest;
use App\Http\Resources\ConversationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = Conversation::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ConversationResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(ConversationRequest $request): JsonResponse
    {
        $item = Conversation::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới cuộc trò chuyện thành công.',
            'data' => new ConversationResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = Conversation::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ConversationResource($item),
        ]);
    }

    public function update(ConversationRequest $request, int $id): JsonResponse
    {
        $item = Conversation::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật cuộc trò chuyện thành công.',
            'data' => new ConversationResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = Conversation::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa cuộc trò chuyện thành công.',
        ]);
    }
}