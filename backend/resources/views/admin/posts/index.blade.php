@extends('admin.layout')

@section('title', 'Kiểm duyệt Bài viết — Quản trị Petopia')
@section('header', 'Bài viết cộng đồng')
@section('subheader', 'Kiểm duyệt hiển thị, ẩn hoặc xóa mềm bài viết vi phạm (không sửa nội dung của tác giả)')

@section('content')
@if($isTrash)
    @include('admin.partials.trash', ['trashItems' => $posts, 'restoreRoute' => 'admin.posts.restore', 'forceRoute' => 'admin.posts.force-delete', 'activeUrl' => route('admin.posts.index')])
@else
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.posts.trash') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác</a>
</div>
<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm nội dung bài viết..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="category_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Hiển thị</option>
            <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Đã ẩn</option>
            <option value="banned" @selected(request('status') === 'banned')>Bị cấm</option>
        </select>
        @if(request()->hasAny(['q', 'category_id', 'status']) && (request('q') !== '' || request('category_id') || request('status')))
            <a href="{{ route('admin.posts.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

<div class="space-y-3">
    @php
        $postStatusLabels = ['active' => 'Hiển thị', 'pending' => 'Chờ duyệt', 'hidden' => 'Đã ẩn', 'banned' => 'Bị cấm'];
    @endphp
    @forelse($posts as $post)
        <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                @if($post->images->first())
                    <img src="{{ $post->images->first()->image_url }}" alt="Ảnh bài viết" class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                @endif
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="font-mono text-xs text-muted">#{{ $post->id }}</span>
                        <span class="text-sm font-semibold text-ink">{{ $post->user?->full_name }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-canvas border border-line text-xs text-stone-600">{{ $post->category?->name ?? 'Chung' }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($post->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-50 text-rose-700') }}">
                            {{ $postStatusLabels[$post->status] ?? $post->status }}
                        </span>
                    </div>
                    <p class="text-sm text-stone-700 leading-relaxed">{{ $post->content }}</p>
                    <div class="mt-2.5 flex flex-wrap items-center gap-4 text-xs text-muted font-mono">
                        <span>♥ {{ $post->likes_count }} lượt thích</span>
                        <a href="{{ route('admin.comments.index', ['post_id' => $post->id]) }}" class="text-accent hover:underline">💬 {{ $post->comments_count }} bình luận</a>
                        <span>🖼 {{ $post->images->count() }} ảnh</span>
                        <span>{{ $post->created_at?->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                <a href="{{ route('admin.posts.show', $post) }}">
                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                </a>
                @if($post->status !== 'active')
                    <form action="{{ route('admin.posts.status', $post) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="active">
                        <x-bladewind::button can_submit="true" color="green" size="tiny">Duyệt / Hiện</x-bladewind::button>
                    </form>
                @endif
                @if($post->status !== 'hidden')
                    <x-bladewind::button type="secondary" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.posts.status', $post) }}', status: 'hidden', title: 'Ẩn bài viết #{{ $post->id }}', desc: 'Nhập lý do ẩn bài viết để lưu nhật ký kiểm duyệt' })">
                        Ẩn bài
                    </x-bladewind::button>
                @endif
                <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.posts.destroy', $post) }}', method: 'DELETE', title: 'Xóa mềm bài viết #{{ $post->id }}', desc: 'Bài viết sẽ bị xóa mềm và giữ lại trong nhật ký xử lý' })">
                    Xóa mềm
                </x-bladewind::button>
            </div>
        </div>
    @empty
        <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có bài viết nào.</div>
    @endforelse

    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        @include('admin.partials.pagination', ['paginator' => $posts])
    </div>
</div>
@endif
@endsection
