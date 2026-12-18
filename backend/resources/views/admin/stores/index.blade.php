@extends('admin.layout')

@section('title', 'Quản lý Cửa hàng & Spa — Quản trị Petopia')
@section('header', 'Cửa hàng & Spa')
@section('subheader', 'Phê duyệt cửa hàng mới, kiểm tra thông tin xác minh (không tự sửa giá/dịch vụ thay chủ cửa hàng)')

@section('content')
@if($isTrash)
    @include('admin.partials.trash', ['trashItems' => $stores, 'restoreRoute' => 'admin.stores.restore', 'forceRoute' => 'admin.stores.force-delete', 'activeUrl' => route('admin.stores.index')])
@else
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="bg-surface border border-line rounded-2xl p-4 flex-1">
        <form method="GET" action="{{ route('admin.stores.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm tên cửa hàng, địa chỉ, SĐT..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            <select name="category_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                <option value="">Tất cả danh mục</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
                <option value="approved" @selected(request('status') === 'approved')>Đã duyệt</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Từ chối</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Đã ẩn</option>
            </select>
            @if(request()->hasAny(['q', 'category_id', 'status']) && (request('q') !== '' || request('category_id') || request('status')))
                <a href="{{ route('admin.stores.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
            @endif
        </form>
    </div>

    <a href="{{ route('admin.stores.create') }}">
        <x-bladewind::button color="blue" size="small">+ Thêm cửa hàng</x-bladewind::button>
    </a>
    <a href="{{ route('admin.stores.trash') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác</a>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                    <th class="py-3 px-4">Cửa hàng</th>
                    <th class="py-3 px-4">Chủ sở hữu</th>
                    <th class="py-3 px-4 text-center">Dịch vụ / Đánh giá</th>
                    <th class="py-3 px-4">Trạng thái</th>
                    <th class="py-3 px-4 text-right">Xét duyệt</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm">
                @forelse($stores as $store)
                    <tr class="hover:bg-canvas/40">
                        <td class="py-3.5 px-4 max-w-sm">
                            <div class="flex items-start gap-3">
                                @if($store->images->first())
                                    <img src="{{ $store->images->first()->image_url }}" alt="{{ $store->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0 mt-0.5">
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-ink">{{ $store->name }}</div>
                                    <div class="text-xs text-accent font-medium mt-0.5">{{ $store->category?->name ?? '—' }}</div>
                                    <div class="text-xs text-muted mt-0.5">{{ $store->address }}</div>
                                    <div class="text-xs text-stone-500 font-mono mt-0.5">{{ $store->phone }} · {{ $store->opening_hours }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-semibold text-ink">{{ $store->owner?->full_name }}</div>
                            <div class="text-xs text-muted">{{ $store->email }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono text-xs text-stone-600">
                            <div>{{ $store->services_count }} dịch vụ</div>
                            <a href="{{ route('admin.store-reviews.index', ['pet_store_id' => $store->id]) }}" class="text-amber-600 font-semibold mt-0.5 inline-block hover:underline">
                                ★ {{ $store->reviews_avg_rating ? number_format($store->reviews_avg_rating, 1) : '—' }} ({{ $store->reviews_count }})
                            </a>
                        </td>
                        <td class="py-3.5 px-4">
                            @php
                                $badge = match($store->status) {
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                                };
                                $storeStatusLabel = match($store->status) {
                                    'approved' => 'Đã duyệt',
                                    'pending' => 'Chờ duyệt',
                                    'rejected' => 'Từ chối',
                                    'hidden' => 'Đã ẩn',
                                    default => $store->status,
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $storeStatusLabel }}</span>
                            @if($store->approver)
                                <div class="text-[11px] text-muted mt-1">Bởi: {{ $store->approver->full_name }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex flex-wrap items-center justify-end gap-1.5">
                                <a href="{{ route('admin.stores.show', $store) }}">
                                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                                </a>
                                <a href="{{ route('admin.stores.edit', $store) }}">
                                    <x-bladewind::button type="secondary" size="tiny">Chỉnh sửa</x-bladewind::button>
                                </a>
                                @if($store->status === 'pending')
                                    <form action="{{ route('admin.stores.status', $store) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <x-bladewind::button can_submit="true" color="green" size="tiny">Duyệt</x-bladewind::button>
                                    </form>
                                    <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.stores.status', $store) }}', status: 'rejected', title: 'Từ chối cửa hàng', desc: '{{ addslashes($store->name) }}' })">
                                        Từ chối
                                    </x-bladewind::button>
                                @elseif($store->status === 'approved')
                                    <x-bladewind::button type="secondary" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.stores.status', $store) }}', status: 'hidden', title: 'Tạm ẩn cửa hàng', desc: '{{ addslashes($store->name) }}' })">
                                        Tạm ẩn
                                    </x-bladewind::button>
                                @else
                                    <form action="{{ route('admin.stores.status', $store) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <x-bladewind::button can_submit="true" color="green" size="tiny">Duyệt lại</x-bladewind::button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.stores.destroy', $store) }}" method="POST" onsubmit="return confirm('Xác nhận xóa cửa hàng {{ addslashes($store->name) }}?');">
                                    @csrf @method('DELETE')
                                    <x-bladewind::button can_submit="true" color="red" size="tiny">Xóa</x-bladewind::button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-sm text-muted">Không có cửa hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $stores])
</div>
@endif
@endsection
