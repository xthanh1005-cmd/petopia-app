<?php

namespace App\Http\Controllers\Api;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MessageController extends ApiController
{
    public function index(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $isMember = $conversation->members()->where('user_id', $me->id)->exists();

        if (!$isMember && !$this->isAdminOrMod($me)) {
            return $this->error('Bạn không có quyền xem tin nhắn trong hội thoại này.', 403);
        }

        $messages = $conversation->messages()
            ->with('sender:id,full_name,avatar,role_id')
            ->orderByDesc('id')
            ->paginate($this->perPage($request, 30));

        return $this->paginated($messages);
    }

    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user();
        $member = $conversation->members()->where('user_id', $me->id)->first();

        if (!$member) {
            return $this->error('Bạn không phải thành viên của cuộc hội thoại này.', 403);
        }

        $validated = $request->validate([
            'message_type' => ['nullable', Rule::in(['text', 'image', 'file', 'audio'])],
            'content' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'attachment_url' => ['nullable', 'string', 'max:255'],
        ]);

        $attachmentUrl = $request->hasFile('attachment')
            ? $this->storeUploadedFile($request->file('attachment'), 'messages')
            : ($validated['attachment_url'] ?? null);

        $content = isset($validated['content']) ? trim($validated['content']) : null;

        if (($content === null || $content === '') && !$attachmentUrl) {
            return $this->error('Tin nhắn phải có nội dung hoặc tệp đính kèm.', 422);
        }

        $message = $conversation->messages()->create([
            'sender_id' => $me->id,
            'message_type' => $validated['message_type'] ?? ($attachmentUrl ? 'file' : 'text'),
            'content' => $content,
            'attachment_url' => $attachmentUrl,
        ]);

        $conversation->touch();
        $member->update(['last_read_at' => now()]);

        $message->load('sender:id,full_name,avatar,role_id');

        return $this->success($message, 'Đã gửi tin nhắn.', 201);
    }

    public function destroy(Request $request, Message $message): JsonResponse
    {
        $me = $request->user();

        if ($message->sender_id !== $me->id && !$this->isAdminOrMod($me)) {
            return $this->error('Bạn không có quyền xóa tin nhắn này.', 403);
        }

        $message->delete();

        return $this->success(null, 'Đã xóa tin nhắn.');
    }
}
