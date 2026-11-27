@extends('admin.layout')

@section('title', 'Chi tiết bài viết — Quản trị Petopia')
@section('header', 'Chi tiết bài viết #' . $post->id)
@section('subheader', 'Tác giả: ' . ($post->user?->full_name ?? '—') . ' · Danh mục: ' . ($post->category?->name ?? 'Chung'))

@section('content')
@php $postStatusLabels = ['active' => 'Hiển thị', 'pending' => 'Chờ duyệt', 'hidden' => 'Đã ẩn', 'banned' => 'Bị cấm']; @endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.posts.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    <div class="flex items-center gap-2">
        @if($post->status !== 'active')
            <form action="{{ route('admin.posts.status', $post) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="active">
                <x-bladewind::button can_submit="true" color="green" size="small">Duyệt / Hiện</x-bladewind::button>
            </form>
        @endif
        @if($post->status !== 'hidden')
            <x-bladewind::button type="secondary" size="small" onclick="openReasonModal({ action: '{{ route('admin.posts.status', $post) }}', status: 'hidden', title: 'Ẩn bài viết #{{ $post->id }}', desc: 'Nhập lý do ẩn bài viết' })">
                Ẩn bài
            </x-bladewind::button>
        @endif
        <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.posts.destroy', $post) }}', method: 'DELETE', title: 'Xóa mềm bài viết #{{ $post->id }}', desc: 'Nhập lý do xóa mềm bài viết' })">
            Xóa mềm
        </x-bladewind::button>
    </div>
</div>

<x-bladewind::card>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
        <div class="flex items-center gap-3">
            @include('admin.partials.user_avatar', ['user' => $post->user, 'size' => 'w-10 h-10 text-xs'])
            <div>
                <div class="text-sm font-bold text-slate-900">{{ $post->user?->full_name }}</div>
                <div class="text-xs text-slate-500 font-mono">{{ $post->created_at?->format('d/m/Y H:i') }}</div>
            </div>
        </div>
        <x-bladewind::tag label="{{ $postStatusLabels[$post->status] ?? $post->status }}" color="{{ $post->status === 'active' ? 'green' : ($post->status === 'pending' ? 'yellow' : 'red') }}" />
    </div>

    <p class="text-sm text-slate-800 leading-relaxed mb-4">{{ $post->content }}</p>

    @if($post->images->count() > 0)
        <div class="mb-4">
            <div class="text-xs font-bold text-slate-700 mb-2">Hình ảnh đính kèm ({{ $post->images->count() }} ảnh)</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($post->images as $img)
                    <img src="{{ $img->image_url }}" alt="Ảnh bài viết" class="w-full h-52 object-cover rounded-xl border border-slate-200">
                @endforeach
            </div>
        </div>
    @endif

    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
        <span class="font-mono text-slate-500">♥ {{ $post->likes_count }} lượt thích · 💬 {{ $post->comments_count }} bình luận</span>
        <a href="{{ route('admin.comments.index', ['post_id' => $post->id]) }}" class="text-blue-600 font-semibold hover:underline">Quản lý bình luận của bài này &rarr;</a>
    </div>
</x-bladewind::card>
@endsection
