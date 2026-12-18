@extends('admin.layout')

@section('title', 'Quản lý Bình luận — Quản trị Petopia')
@section('header', 'Bình luận')
@section('subheader', $selectedPost ? 'Đang xem bình luận của bài viết #' . $selectedPost->id : 'Chọn một bài viết để xem và kiểm duyệt toàn bộ bình luận bên trong')

@section('content')
@if($isTrash)
    @include('admin.partials.trash', ['trashItems' => $comments, 'restoreRoute' => 'admin.comments.restore', 'forceRoute' => 'admin.comments.force-delete', 'activeUrl' => route('admin.comments.index')])
@else
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.comments.trash') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác</a>
</div>
@if($selectedPost)
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.comments.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface border border-line text-xs font-semibold text-ink hover:bg-canvas">
            &larr; Quay lại danh sách bài viết
        </a>
        <span class="text-xs font-mono text-muted">Bài viết #{{ $selectedPost->id }} · {{ $selectedPost->user?->full_name }}</span>
    </div>

    <div class="bg-surface border border-line rounded-2xl p-4 mb-5">
        <div class="text-xs font-semibold text-accent mb-1">{{ $selectedPost->category?->name ?? 'Bài viết cộng đồng' }}</div>
        <p class="text-sm text-stone-700">{{ $selectedPost->content }}</p>
    </div>
@endif

<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.comments.index') }}" class="flex flex-wrap items-center gap-3">
        @if($selectedPost)
            <input type="hidden" name="post_id" value="{{ $selectedPost->id }}">
        @endif
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm nội dung bình luận..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Hiển thị</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Đã ẩn</option>
        </select>
        @if(request()->hasAny(['q', 'status']) && (request('q') !== '' || request('status')))
            <a href="{{ route('admin.comments.index', $selectedPost ? ['post_id' => $selectedPost->id] : []) }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

@if($posts !== null)
    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                        <th class="py-3 px-4 whitespace-nowrap">Bài viết</th>
                        <th class="py-3 px-4 whitespace-nowrap">Tác giả / Danh mục</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Tổng bình luận</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-sm">
                    @forelse($posts as $post)
                        <tr class="hover:bg-canvas/40">
                            <td class="py-3.5 px-4 max-w-md">
                                <div class="font-mono text-xs text-muted mb-0.5">#{{ $post->id }}</div>
                                <div class="text-sm text-ink line-clamp-2">{{ $post->content }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-xs font-semibold text-ink">{{ $post->user?->full_name }}</div>
                                <div class="text-xs text-muted">{{ $post->category?->name ?? 'Chung' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs">
                                <span class="font-semibold text-ink">{{ $post->comments_count }} bình luận</span>
                                @if($post->hidden_comments_count > 0)
                                    <div class="text-rose-600 text-[11px]">({{ $post->hidden_comments_count }} đã ẩn)</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.comments.index', ['post_id' => $post->id]) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold whitespace-nowrap">
                                    Xem bình luận ({{ $post->comments_count }})
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-8 text-center text-sm text-muted">Chưa có bài viết nào có bình luận.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $posts])
    </div>
@else
    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="divide-y divide-line">
            @forelse($comments as $comment)
                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4 hover:bg-canvas/30">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <span class="font-mono text-xs text-muted">#{{ $comment->id }}</span>
                            <span class="text-sm font-semibold text-ink">{{ $comment->user?->full_name }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $comment->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $comment->status === 'active' ? 'Hiển thị' : 'Đã ẩn' }}
                            </span>
                            @if($comment->parent_id)
                                <span class="text-[11px] font-mono text-muted">↳ Phản hồi #{{ $comment->parent_id }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-stone-800">{{ $comment->content }}</p>
                        @if(!$selectedPost && $comment->post)
                            <div class="mt-2 text-xs text-muted">
                                Thuộc bài viết #{{ $comment->post->id }}:
                                <a href="{{ route('admin.comments.index', ['post_id' => $comment->post->id]) }}" class="text-accent hover:underline">
                                    {{ \Illuminate\Support\Str::limit($comment->post->content, 80) }}
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                        <button type="button"
                                onclick="openDetailModal('comment-detail-{{ $comment->id }}', 'Chi tiết bình luận #{{ $comment->id }}')"
                                class="px-3 py-1.5 rounded-lg border border-line hover:bg-canvas text-xs font-semibold">Xem chi tiết</button>
                        @if($comment->status === 'active')
                            <button type="button"
                                    onclick="openReasonModal({ action: '{{ route('admin.comments.status', $comment) }}', status: 'hidden', title: 'Ẩn bình luận #{{ $comment->id }}', desc: 'Nhập lý do ẩn bình luận (spam, xúc phạm, quấy rối...)' })"
                                    class="px-3 py-1.5 rounded-lg border border-line hover:bg-canvas text-xs font-semibold">Ẩn</button>
                        @else
                            <form action="{{ route('admin.comments.status', $comment) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Khôi phục</button>
                            </form>
                        @endif
                        <button type="button"
                                onclick="openReasonModal({ action: '{{ route('admin.comments.destroy', $comment) }}', method: 'DELETE', title: 'Xóa mềm bình luận #{{ $comment->id }}', desc: 'Nhập lý do xóa mềm bình luận vi phạm' })"
                                class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold">Xóa mềm</button>
                    </div>
                </div>
                <template id="comment-detail-{{ $comment->id }}">
                    <div class="space-y-3">
                        <div><span class="text-xs text-muted">Người bình luận:</span> <div class="font-semibold">{{ $comment->user?->full_name }} ({{ $comment->user?->email }})</div></div>
                        <div><span class="text-xs text-muted">Thời gian:</span> <div class="font-mono text-xs">{{ $comment->created_at?->format('d/m/Y H:i:s') }}</div></div>
                        <div><span class="text-xs text-muted">Nội dung bình luận:</span> <div class="mt-1 p-3 rounded-xl bg-canvas border border-line">{{ $comment->content }}</div></div>
                        @if($comment->parent)
                            <div><span class="text-xs text-muted">Trả lời bình luận #{{ $comment->parent->id }}:</span> <div class="mt-1 p-3 rounded-xl bg-canvas/60 border border-line text-xs">{{ $comment->parent->content }}</div></div>
                        @endif
                        @if($comment->post)
                            <div><span class="text-xs text-muted">Bài viết gốc #{{ $comment->post->id }}:</span> <div class="mt-1 p-3 rounded-xl bg-canvas/60 border border-line text-xs">{{ $comment->post->content }}</div></div>
                        @endif
                    </div>
                </template>
            @empty
                <div class="p-8 text-center text-sm text-muted">Không có bình luận nào phù hợp.</div>
            @endforelse
        </div>
        @include('admin.partials.pagination', ['paginator' => $comments])
    </div>
@endif
@endif
@endsection
