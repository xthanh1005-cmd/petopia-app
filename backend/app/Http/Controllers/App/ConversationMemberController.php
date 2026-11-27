<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;

use App\Models\ConversationMember;
use App\Http\Requests\ConversationMemberRequest;
use App\Http\Resources\ConversationMemberResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationMemberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = ConversationMember::latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ConversationMemberResource::collection($items)->response()->getData(true),
        ]);
    }

    public function store(ConversationMemberRequest $request): JsonResponse
    {
        $item = ConversationMember::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tạo mới cuộc trò chuyện thành viên thành công.',
            'data' => new ConversationMemberResource($item),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $item = ConversationMember::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ConversationMemberResource($item),
        ]);
    }

    public function update(ConversationMemberRequest $request, int $id): JsonResponse
    {
        $item = ConversationMember::findOrFail($id);
        $item->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật cuộc trò chuyện thành viên thành công.',
            'data' => new ConversationMemberResource($item),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $item = ConversationMember::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa cuộc trò chuyện thành viên thành công.',
        ]);
    }
}