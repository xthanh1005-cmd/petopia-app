<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPostController extends Controller
{
    public function index(Request $request): View
    {
        $isTrash = $request->boolean('trash');
        $query = ($isTrash ? Post::onlyTrashed() : Post::query())->with(['user', 'category', 'images'])
            ->withCount(['likes', 'comments']);

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where('content', 'like', "%{$search}%");
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $posts = $query->latest()->paginate(10)->withQueryString();
        $categories = PostCategory::orderBy('id')->get();

        return view('admin.posts.index', compact('posts', 'categories', 'isTrash'));
    }

    public function trash(Request $request): View
    {
        $request->merge(['trash' => '1']);
        return $this->index($request);
    }

    public function restore(int $id): RedirectResponse
    {
        Post::onlyTrashed()->findOrFail($id)->restore();
        AdminActivityLog::record('Khôi phục bài viết', 'post', $id, 'Khôi phục từ thùng rác');
        return redirect()->route('admin.posts.trash')->with('success', "Đã khôi phục bài viết #{$id}.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Post::onlyTrashed()->findOrFail($id)->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn bài viết', 'post', $id, 'Xóa khỏi thùng rác');
        return redirect()->route('admin.posts.trash')->with('success', "Đã xóa vĩnh viễn bài viết #{$id}.");
    }

    public function show(Post $post): View
    {
        $post->load(['user', 'category', 'images', 'comments.user'])->loadCount(['likes', 'comments']);

        return view('admin.posts.show', compact('post'));
    }

    public function updateStatus(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,pending,hidden,banned'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if (in_array($data['status'], ['hidden', 'banned'], true) && empty(trim((string) ($data['reason'] ?? '')))) {
            return back()->with('error', 'Vui lòng nhập lý do khi ẩn hoặc cấm bài viết.');
        }

        $old = $post->status;
        $post->update(['status' => $data['status']]);

        AdminActivityLog::record(
            'Kiểm duyệt bài viết',
            'post',
            $post->id,
            $data['reason'] ?? null,
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái bài viết #{$post->id}.");
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $post->delete();

        AdminActivityLog::record('Xóa mềm bài viết', 'post', $post->id, $data['reason']);

        return back()->with('success', "Đã xóa mềm bài viết #{$post->id}.");
    }
}
