<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCommentController extends Controller
{
    public function index(Request $request): View
    {
        $postId = $request->get('post_id');
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status');
        $isTrash = $request->boolean('trash');

        $selectedPost = null;
        $posts = null;
        $comments = null;

        if ($isTrash) {
            $posts = null;
            $query = Comment::onlyTrashed()->with(['user', 'post.user', 'parent']);
            if ($postId) $query->where('post_id', $postId);
            if ($search !== '') $query->where('content', 'like', "%{$search}%");
            $comments = $query->latest('deleted_at')->paginate(10)->withQueryString();
            $selectedPost = $postId ? Post::withTrashed()->with(['user', 'category'])->findOrFail($postId) : null;
        } elseif ($postId || $search !== '' || $status) {
            if ($postId) {
                $selectedPost = Post::with(['user', 'category'])->findOrFail($postId);
            }

            $query = Comment::with(['user', 'post.user', 'parent']);

            if ($postId) {
                $query->where('post_id', $postId);
            }
            if ($search !== '') {
                $query->where('content', 'like', "%{$search}%");
            }
            if ($status) {
                $query->where('status', $status);
            }

            $comments = $query->latest()->paginate(10)->withQueryString();
        } else {
            $posts = Post::has('comments')
                ->with(['user', 'category'])
                ->withCount([
                    'comments',
                    'comments as hidden_comments_count' => fn ($q) => $q->where('status', 'hidden'),
                ])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.comments.index', compact('posts', 'comments', 'selectedPost', 'isTrash'));
    }

    public function trash(Request $request): View
    {
        $request->merge(['trash' => '1']);
        return $this->index($request);
    }

    public function restore(int $id): RedirectResponse
    {
        Comment::onlyTrashed()->findOrFail($id)->restore();
        AdminActivityLog::record('Khôi phục bình luận', 'comment', $id, 'Khôi phục từ thùng rác');
        return redirect()->route('admin.comments.trash')->with('success', "Đã khôi phục bình luận #{$id}.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Comment::onlyTrashed()->findOrFail($id)->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn bình luận', 'comment', $id, 'Xóa khỏi thùng rác');
        return redirect()->route('admin.comments.trash')->with('success', "Đã xóa vĩnh viễn bình luận #{$id}.");
    }

    public function updateStatus(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,hidden'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['status'] === 'hidden' && empty(trim((string) ($data['reason'] ?? '')))) {
            return back()->with('error', 'Vui lòng nhập lý do khi ẩn bình luận.');
        }

        $old = $comment->status;
        $comment->update(['status' => $data['status']]);

        AdminActivityLog::record(
            $data['status'] === 'hidden' ? 'Ẩn bình luận' : 'Khôi phục bình luận',
            'comment',
            $comment->id,
            $data['reason'] ?? null,
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái bình luận #{$comment->id}.");
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $comment->delete();

        AdminActivityLog::record('Xóa mềm bình luận', 'comment', $comment->id, $data['reason']);

        return back()->with('success', "Đã xóa mềm bình luận #{$comment->id}.");
    }
}
