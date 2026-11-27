@extends('admin.layout')

@section('title', 'Chi tiết cửa hàng — Quản trị Petopia')
@section('header', $store->name)
@section('subheader', ($store->category?->name ?? 'Cửa hàng') . ' · Chủ sở hữu: ' . ($store->owner?->full_name ?? '—'))

@section('content')
@php
    $storeStatusLabel = match($store->status) {
        'approved' => 'Đã duyệt',
        'pending' => 'Chờ duyệt',
        'rejected' => 'Từ chối',
        'hidden' => 'Đã ẩn',
        default => $store->status,
    };
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.stores.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    <div class="flex items-center gap-2">
        @if($store->status === 'pending')
            <form action="{{ route('admin.stores.status', $store) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <x-bladewind::button can_submit="true" color="green" size="small">Duyệt cửa hàng</x-bladewind::button>
            </form>
            <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.stores.status', $store) }}', status: 'rejected', title: 'Từ chối cửa hàng', desc: '{{ addslashes($store->name) }}' })">
                Từ chối
            </x-bladewind::button>
        @elseif($store->status === 'approved')
            <x-bladewind::button type="secondary" size="small" onclick="openReasonModal({ action: '{{ route('admin.stores.status', $store) }}', status: 'hidden', title: 'Tạm ẩn cửa hàng', desc: '{{ addslashes($store->name) }}' })">
                Tạm ẩn
            </x-bladewind::button>
        @else
            <form action="{{ route('admin.stores.status', $store) }}" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <x-bladewind::button can_submit="true" color="green" size="small">Duyệt lại</x-bladewind::button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin cửa hàng">
        <div class="mb-3">
            <x-bladewind::tag label="{{ $storeStatusLabel }}" color="{{ $store->status === 'approved' ? 'green' : ($store->status === 'pending' ? 'yellow' : 'red') }}" />
        </div>
        <dl class="space-y-2.5 text-xs">
            <div><dt class="text-slate-500">Chủ sở hữu:</dt><dd class="font-semibold">{{ $store->owner?->full_name }}</dd></div>
            <div><dt class="text-slate-500">Số điện thoại:</dt><dd class="font-mono font-semibold">{{ $store->phone }}</dd></div>
            <div><dt class="text-slate-500">Email / Website:</dt><dd>{{ $store->email ?? '—' }} · {{ $store->website ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Giờ mở cửa:</dt><dd class="font-mono">{{ $store->opening_hours ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Địa chỉ:</dt><dd>{{ $store->address }}</dd></div>
            <div><dt class="text-slate-500">Mô tả:</dt><dd class="mt-1 text-slate-700">{{ $store->description }}</dd></div>
            @if($store->approver)
                <div class="pt-2 border-t border-slate-100"><dt class="text-slate-500">Người duyệt:</dt><dd class="font-semibold">{{ $store->approver->full_name }} ({{ $store->approved_at }})</dd></div>
            @endif
        </dl>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Hình ảnh cửa hàng ({{ $store->images->count() }} ảnh)">
            @if($store->images->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($store->images as $img)
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ $img->image_url }}" alt="{{ $store->name }}" class="w-full h-40 object-cover">
                            @if($img->caption)
                                <div class="px-2.5 py-1.5 text-[11px] text-slate-600 truncate">{{ $img->caption }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Chưa có hình ảnh cửa hàng." />
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Bảng giá dịch vụ ({{ $store->services->count() }})">
            @forelse($store->services as $sv)
                <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 text-xs">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $sv->service_name }}</div>
                        <div class="text-slate-500">{{ $sv->description }}</div>
                    </div>
                    <div class="font-mono font-bold text-blue-600 shrink-0 ml-3">{{ number_format($sv->price_from) }}đ – {{ number_format($sv->price_to) }}đ</div>
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có dịch vụ nào." />
            @endforelse
        </x-bladewind::card>

        <x-bladewind::card title="Đánh giá từ khách hàng ({{ $store->reviews_count }} — ★ {{ $store->reviews_avg_rating ? number_format($store->reviews_avg_rating, 1) : '—' }})">
            <div class="mb-3 text-right">
                <a href="{{ route('admin.store-reviews.index', ['pet_store_id' => $store->id]) }}" class="text-xs font-semibold text-blue-600 hover:underline">Quản lý tất cả đánh giá của cửa hàng này &rarr;</a>
            </div>
            @forelse($store->reviews->take(5) as $rev)
                <div class="py-2.5 border-b border-slate-100 last:border-0 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold">{{ $rev->user?->full_name }}</span>
                        <span class="font-mono text-amber-600 font-bold">{{ str_repeat('★', $rev->rating) }}</span>
                    </div>
                    <p class="text-slate-600 mt-1">{{ $rev->content }}</p>
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có đánh giá nào." />
            @endforelse
        </x-bladewind::card>
    </div>
</div>
@endsection
