<?php

namespace App\Http\Controllers\Api;

use App\Models\Conversation;
use App\Models\ConversationMember;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConversationController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $me = $request->user();

        $conversations = Conversation::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', $me->id))
            ->with(['members.user:id,full_name,avatar,role_id'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($this->perPage($request));

        $convIds = $conversations->getCollection()->pluck('id');

        $latestByConv = Message::query()
            ->whereIn('conversation_id', $convIds)
            ->with('sender:id,full_name,avatar')
            ->orderByDesc('id')
            ->get()
            ->unique('conversation_id')
            ->keyBy('conversation_id');

        $conversations->getCollection()->transform(function (Conversation $conv) use ($me, $latestByConv) {
            $myMember = $conv->members->firstWhere('user_id', $me->id);
            $lastReadAt = $myMember?->last_read_at;

            $unreadQuery = Message::where('conversation_id', $conv->id)
                ->where('sender_id', '!=', $me->id);

            if ($lastReadAt) {
                $unreadQuery->where('created_at', '>', $lastReadAt);
            }

            $conv->setAttribute('last_message', $latestByConv->get($conv->id));
            $conv->setAttribute('unread_count', $unreadQuery->count());

            return $conv;
        });

        return $this->paginated($conversations);
    }

    public function store(Request $request): JsonResponse
    {
        $me = $request->user();

        $validated = $request->validate([
            'conversation_type' => ['nullable', Rule::in(['direct', 'group'])],
            'participant_id' => ['nullable', 'integer', 'exists:users,id'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $type = $validated['conversation_type'] ?? 'direct';

        if ($type === 'direct') {
            $otherId = $validated['participant_id'] ?? ($validated['user_ids'][0] ?? null);

            if (!$otherId) {
                return $this->error('Vui lòng chọn người nhận để bắt đầu trò chuyện.', 422);
            }

            if ((int) $otherId === $me->id) {
                return $this->error('Không thể tạo hội thoại 1-1 với chính mình.', 422);
            }

            $existing = Conversation::query()
                ->where('conversation_type', 'direct')
                ->whereHas('members', fn ($q) => $q->where('user_id', $me->id))
                ->whereHas('members', fn ($q) => $q->where('user_id', (int) $otherId))
                ->has('members', '=', 2)
                ->with('members.user:id,full_name,avatar,role_id')
                ->first();

            if ($existing) {
                return $this->success($existing, 'Đã tải cuộc hội thoại.');
            }

            $conversation = DB::transaction(function () use ($me, $otherId) {
                $conversation = Conversation::create(['conversation_type' => 'direct']);
                $now = now();

                ConversationMember::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $me->id,
                    'joined_at' => $now,
                ]);
                ConversationMember::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => (int) $otherId,
                    'joined_at' => $now,
                ]);

                return $conversation;
            });

            $conversation->load('members.user:id,full_name,avatar,role_id');

            return $this->success($conversation, 'Đã tạo cuộc hội thoại.', 201);
        }

        $memberIds = collect($validated['user_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->push($me->id)
            ->unique()
            ->values();

        if ($memberIds->count() < 3) {
            return $this->error('Nhóm trò chuyện cần ít nhất 3 thành viên.', 422);
        }

        $conversation = DB::transaction(function () use ($memberIds) {
            $conversation = Conversation::create(['conversation_type' => 'group']);
            $now = now();

            foreach ($memberIds as $userId) {
                ConversationMember::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $userId,
                    'joined_at' => $now,
                ]);
            }

            return $conversation;
        });

        $conversation->load('members.user:id,full_name,avatar,role_id');

        return $this->success($conversation, 'Đã tạo nhóm trò chuyện.', 201);
    }

    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $isMember = $conversation->members()->where('user_id', $me->id)->exists();

        if (!$isMember && !$this->isAdminOrMod($me)) {
            return $this->error('Bạn không phải thành viên của cuộc hội thoại này.', 403);
        }

        $conversation->load('members.user:id,full_name,avatar,role_id');

        return $this->success($conversation);
    }

    public function markAsRead(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $member = $conversation->members()->where('user_id', $me->id)->first();

        if (!$member) {
            return $this->error('Bạn không phải thành viên của cuộc hội thoại này.', 403);
        }

        $now = now();
        $member->update(['last_read_at' => $now]);

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => $now]);

        return $this->success(['last_read_at' => $now], 'Đã đánh dấu đã đọc.');
    }
}
