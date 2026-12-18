<?php

namespace App\Http\Controllers\Api;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends ApiController
{
    public function index(Post $post, Request $request): JsonResponse
    {
        $comments = $post->comments()
            ->whereNull('parent_id')
            ->where('status', 'active')
            ->with([
                'user:id,full_name,avatar,role_id',
                'replies' => fn ($q) => $q->where('status', 'active')
                    ->with('user:id,full_name,avatar,role_id')
                    ->orderBy('created_at'),
            ])
            ->orderBy('created_at')
            ->paginate($this->perPage($request));

        return $this->paginated($comments);
    }

    public function store(Request $request, Post $post): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        $parent = null;
        if (!empty($validated['parent_id'])) {
            $parent = Comment::where('id', $validated['parent_id'])
                ->where('post_id', $post->id)
                ->first();
            if (!$parent) {
                return $this->error('Bình luận cha không thuộc bài viết này.', 422);
            }
        }

        $me = $request->user();

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $me->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
            'status' => 'active',
        ]);

        $comment->load('user:id,full_name,avatar,role_id');

        if ($post->user_id !== $me->id) {
            $this->notifyUser(
                $post->user_id,
                'comment',
                'Bình luận mới',
                "{$me->full_name} đã bình luận về bài viết của bạn.",
                ['post_id' => $post->id, 'comment_id' => $comment->id]
            );
        }

        if ($parent && $parent->user_id !== $me->id && $parent->user_id !== $post->user_id) {
            $this->notifyUser(
                $parent->user_id,
                'comment',
                'Phản hồi bình luận',
                "{$me->full_name} đã phản hồi bình luận của bạn.",
                ['post_id' => $post->id, 'comment_id' => $comment->id, 'parent_id' => $parent->id]
            );
        }

        return $this->success($comment, 'Đã gửi bình luận.', 201);
    }

    public function update(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền chỉnh sửa bình luận này.', 403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $comment->update(['content' => $validated['content']]);
        $comment->load('user:id,full_name,avatar,role_id');

        return $this->success($comment, 'Cập nhật bình luận thành công.');
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        $comment->load('post');
        $me = $request->user();

        $canDelete = $comment->user_id === $me->id
            || $comment->post?->user_id === $me->id
            || $this->isAdminOrMod($me);

        if (!$canDelete) {
            return $this->error('Bạn không có quyền xóa bình luận này.', 403);
        }

        $comment->delete();

        return $this->success(null, 'Đã xóa bình luận.');
    }
}
