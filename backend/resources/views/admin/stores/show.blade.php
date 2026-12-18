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
    $hasValidCoordinates = $store->latitude !== null
        && $store->longitude !== null
        && !((float) $store->latitude === 0.0 && (float) $store->longitude === 0.0);
    $mapQuery = $hasValidCoordinates
        ? $store->latitude . ',' . $store->longitude
        : $store->address;
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.stores.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.stores.edit', $store) }}">
            <x-bladewind::button type="secondary" size="small">Chỉnh sửa</x-bladewind::button>
        </a>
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
        <form action="{{ route('admin.stores.destroy', $store) }}" method="POST" onsubmit="return confirm('Xác nhận xóa cửa hàng {{ addslashes($store->name) }}?');">
            @csrf @method('DELETE')
            <x-bladewind::button can_submit="true" color="red" size="small">Xóa cửa hàng</x-bladewind::button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="space-y-5">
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
                <div>
                    <dt class="text-slate-500">Tọa độ & Bản đồ:</dt>
                    <dd class="mt-1 space-y-2">
                        @if($hasValidCoordinates)
                            <div class="font-mono text-[11px] text-slate-700">{{ $store->latitude }}, {{ $store->longitude }}</div>
                        @else
                            <div class="text-[11px] text-amber-700">Chưa có tọa độ GPS</div>
                        @endif
                        <div class="flex flex-wrap gap-2">
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener"
                               class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold text-[11px] hover:bg-blue-100">
                                Mở trên Google Maps
                            </a>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($mapQuery) }}" target="_blank" rel="noopener"
                               class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 font-semibold text-[11px] hover:bg-emerald-100">
                                Chỉ đường
                            </a>
                        </div>
                    </dd>
                </div>
                <div><dt class="text-slate-500">Mô tả:</dt><dd class="mt-1 text-slate-700">{{ $store->description }}</dd></div>
                @if($store->approver)
                    <div class="pt-2 border-t border-slate-100"><dt class="text-slate-500">Người duyệt:</dt><dd class="font-semibold">{{ $store->approver->full_name }} ({{ $store->approved_at }})</dd></div>
                @endif
            </dl>
        </x-bladewind::card>

        @if($hasValidCoordinates)
            <x-bladewind::card title="Vị trí cửa hàng trên bản đồ">
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
                <div id="store-detail-map" class="w-full h-60 rounded-xl overflow-hidden border border-slate-200 z-0"></div>
                <p class="mt-2 text-[11px] text-slate-500">Bản đồ © OpenStreetMap contributors</p>
            </x-bladewind::card>
        @endif
    </div>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Hình ảnh cửa hàng ({{ $store->images->count() }} ảnh)">
            @if($store->images->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($store->images as $img)
                        <div class="relative rounded-xl overflow-hidden border {{ $loop->first ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-200' }} bg-slate-50 flex flex-col">
                            @if($loop->first)
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-semibold shadow-sm">
                                    Ảnh chính
                                </span>
                            @endif
                            <img src="{{ $img->image_url }}" alt="{{ $store->name }}" class="w-full h-40 object-cover">
                            @if($img->caption)
                                <div class="px-2.5 py-1.5 text-[11px] text-slate-600 truncate">{{ $img->caption }}</div>
                            @endif
                            @if(!$loop->first)
                                <form action="{{ route('admin.stores.images.primary', [$store, $img]) }}" method="POST" class="p-2 border-t border-slate-200 bg-white mt-auto">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full py-1 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 text-[11px] font-semibold transition-colors">
                                        Đặt làm ảnh chính
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Chưa có hình ảnh cửa hàng." />
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Bảng giá dịch vụ ({{ $store->services->count() }})">
            <div class="flex items-center justify-end pb-3 mb-3 border-b border-slate-100">
                <a href="{{ route('admin.stores.services.trash', $store) }}" class="px-3 py-1.5 mr-2 rounded-lg border border-line text-[11px] font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác</a>
                <x-bladewind::button color="blue" size="tiny" onclick="openServiceModal()">
                    + Thêm dịch vụ
                </x-bladewind::button>
            </div>
            @forelse($store->services as $sv)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-2.5 border-b border-slate-100 last:border-0 text-xs">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-900">{{ $sv->service_name }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $sv->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $sv->status === 'active' ? 'Hoạt động' : 'Tạm ngưng' }}
                            </span>
                        </div>
                        @if($sv->description)
                            <div class="text-slate-500 mt-0.5">{{ $sv->description }}</div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="font-mono font-bold text-blue-600 mr-1">{{ number_format($sv->price_from) }}đ – {{ number_format($sv->price_to) }}đ</span>
                        <button type="button"
                            data-action="{{ route('admin.stores.services.update', [$store, $sv]) }}"
                            data-service-name="{{ $sv->service_name }}"
                            data-description="{{ $sv->description ?? '' }}"
                            data-price-from="{{ (int) $sv->price_from }}"
                            data-price-to="{{ (int) $sv->price_to }}"
                            data-status="{{ $sv->status }}"
                            onclick="openServiceModalFromButton(this)"
                            class="bw-button tiny secondary">
                            Chỉnh sửa
                        </button>
                        <form action="{{ route('admin.stores.services.destroy', [$store, $sv]) }}" method="POST" onsubmit="return confirm('Xác nhận xóa dịch vụ {{ addslashes($sv->service_name) }}?');">
                            @csrf @method('DELETE')
                            <x-bladewind::button can_submit="true" color="red" size="tiny">Xóa</x-bladewind::button>
                        </form>
                    </div>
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

<!-- Modal thêm / chỉnh sửa dịch vụ -->
<div id="service-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="bg-white border border-slate-200 rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h3 id="service-modal-title" class="text-base font-bold text-slate-900">Thêm dịch vụ mới</h3>
        <form id="service-modal-form" method="POST" action="{{ route('admin.stores.services.store', $store) }}" class="mt-4 space-y-3.5">
            @csrf
            <input type="hidden" name="_method" id="service-modal-method" value="POST">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tên dịch vụ <span class="text-rose-600">*</span></label>
                <input type="text" name="service_name" id="service-modal-name" required placeholder="VD: Tắm sấy trọn gói"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Giá từ (VNĐ) <span class="text-rose-600">*</span></label>
                    <input type="number" min="0" step="1000" name="price_from" id="service-modal-price-from" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Giá đến (VNĐ) <span class="text-rose-600">*</span></label>
                    <input type="number" min="0" step="1000" name="price_to" id="service-modal-price-to" required
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Trạng thái</label>
                <select name="status" id="service-modal-status" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Tạm ngưng</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mô tả dịch vụ</label>
                <textarea name="description" id="service-modal-desc" rows="2" placeholder="Mô tả quy trình dịch vụ..."
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:border-blue-500"></textarea>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2">
                <x-bladewind::button type="secondary" size="small" onclick="closeServiceModal()">Hủy</x-bladewind::button>
                <x-bladewind::button can_submit="true" color="blue" size="small">Lưu dịch vụ</x-bladewind::button>
            </div>
        </form>
    </div>
</div>

<script>
    function openServiceModalFromButton(btn) {
        openServiceModal({
            action: btn.dataset.action,
            service_name: btn.dataset.serviceName,
            description: btn.dataset.description,
            price_from: btn.dataset.priceFrom,
            price_to: btn.dataset.priceTo,
            status: btn.dataset.status,
        });
    }

    function openServiceModal(data = null) {
        const modal = document.getElementById('service-modal');
        const form = document.getElementById('service-modal-form');
        const methodInput = document.getElementById('service-modal-method');
        const title = document.getElementById('service-modal-title');

        if (data) {
            title.textContent = 'Chỉnh sửa dịch vụ';
            form.action = data.action;
            methodInput.value = 'PUT';
            document.getElementById('service-modal-name').value = data.service_name || '';
            document.getElementById('service-modal-price-from').value = data.price_from ?? 0;
            document.getElementById('service-modal-price-to').value = data.price_to ?? 0;
            document.getElementById('service-modal-status').value = data.status || 'active';
            document.getElementById('service-modal-desc').value = data.description || '';
        } else {
            title.textContent = 'Thêm dịch vụ mới';
            form.action = '{{ route('admin.stores.services.store', $store) }}';
            methodInput.value = 'POST';
            document.getElementById('service-modal-name').value = '';
            document.getElementById('service-modal-price-from').value = '';
            document.getElementById('service-modal-price-to').value = '';
            document.getElementById('service-modal-status').value = 'active';
            document.getElementById('service-modal-desc').value = '';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeServiceModal() {
        const modal = document.getElementById('service-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@if($hasValidCoordinates)
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (() => {
        const el = document.getElementById('store-detail-map');
        if (!el || !window.L) return;
        const lat = {{ (float) $store->latitude }};
        const lng = {{ (float) $store->longitude }};
        const map = L.map(el).setView([lat, lng], 16);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        const marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup(@json($store->name . ' — ' . $store->address)).openPopup();
        map.whenReady(() => map.invalidateSize());
    })();
</script>
@endif
@endsection
