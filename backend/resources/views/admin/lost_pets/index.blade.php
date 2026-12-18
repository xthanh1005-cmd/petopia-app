@extends('admin.layout')

@section('title', 'Thú cưng thất lạc — Quản trị Petopia')
@section('header', 'Thú cưng thất lạc')
@section('subheader', 'Quản lý tin báo thú cưng thất lạc; chỉ chủ bài đăng mới có quyền xác nhận đã tìm thấy')

@section('content')
@if($isTrash)
    @include('admin.partials.trash', ['trashItems' => $lostReports, 'restoreRoute' => 'admin.lost-pets.restore', 'forceRoute' => 'admin.lost-pets.force-delete', 'activeUrl' => route('admin.lost-pets.index')])
@else
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="bg-surface border border-line rounded-2xl p-4 flex-1">
        <form method="GET" action="{{ route('admin.lost-pets.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm tiêu đề, giống loài, địa chỉ..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                <option value="">Tất cả trạng thái</option>
                <option value="lost" @selected(request('status') === 'lost')>Đang tìm</option>
                <option value="found" @selected(request('status') === 'found')>Đã tìm thấy</option>
                <option value="closed" @selected(request('status') === 'closed')>Đã đóng</option>
            </select>
            @if(request()->hasAny(['q', 'status']) && (request('q') !== '' || request('status')))
                <a href="{{ route('admin.lost-pets.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
            @endif
        </form>
    </div>

    <a href="{{ route('admin.lost-pets.create') }}">
        <x-bladewind::button color="blue" size="small">+ Đăng tin thất lạc</x-bladewind::button>
    </a>
    <a href="{{ route('admin.lost-pets.trash') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác</a>
</div>

<div class="space-y-3">
    @php $lostLabels = ['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng']; @endphp
    @forelse($lostReports as $report)
        @php
            $isAdminOwned = $report->user_id === auth()->id() || $report->user?->role?->slug === 'admin';
            $canDelete = $isAdminOwned || $report->status === 'closed';
        @endphp
        <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $report->status === 'lost' ? 'bg-rose-100 text-rose-700' : ($report->status === 'found' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600') }}">
                        {{ $lostLabels[$report->status] ?? $report->status }}
                    </span>
                    @if($isAdminOwned)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700">Admin đăng</span>
                    @endif
                    <span class="font-semibold text-sm text-ink">{{ $report->title }}</span>
                </div>
                <p class="text-xs text-stone-600">{{ $report->description }}</p>
                <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Người đăng: <strong>{{ $report->user?->full_name }}</strong></span>
                    <span>Loài: <strong>{{ $report->species }}</strong> ({{ $report->breed ?? '—' }})</span>
                    <span>Vị trí: {{ $report->last_seen_address }}</span>
                    <span class="font-mono">SĐT: {{ $report->contact_phone }}</span>
                    @if(is_null($report->reward))
                        <span class="font-mono text-accent font-semibold">Hậu tạ: Giá cả thương lượng</span>
                    @elseif($report->reward > 0)
                        <span class="font-mono text-accent font-semibold">Hậu tạ: {{ number_format($report->reward) }}đ</span>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                <a href="{{ route('admin.lost-pets.show', $report) }}">
                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                </a>
                @if($isAdminOwned)
                    <a href="{{ route('admin.lost-pets.edit', $report) }}">
                        <x-bladewind::button type="secondary" size="tiny">Chỉnh sửa</x-bladewind::button>
                    </a>
                @endif
                @if($report->status === 'lost')
                    @if($isAdminOwned)
                        <x-bladewind::button color="green" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'found', title: 'Đánh dấu đã tìm thấy #{{ $report->id }}', desc: 'Xác nhận thú cưng đã được tìm thấy' })">
                            Đã tìm thấy
                        </x-bladewind::button>
                        <x-bladewind::button type="secondary" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'closed', title: 'Đóng tin thất lạc #{{ $report->id }}', desc: 'Nhập lý do đóng tin' })">
                            Đóng tin
                        </x-bladewind::button>
                    @else
                        <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'closed', title: 'Đóng bài vi phạm #{{ $report->id }}', desc: 'Nhập lý do đóng bài đăng vi phạm tiêu chuẩn (tin giả mạo, lừa đảo...)' })">
                            Đóng bài vi phạm
                        </x-bladewind::button>
                    @endif
                @elseif($isAdminOwned && $report->status === 'closed')
                    <x-bladewind::button color="blue" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'lost', title: 'Mở lại tin thất lạc #{{ $report->id }}', desc: 'Nhập lý do mở lại tin tìm thú cưng' })">
                        Mở lại
                    </x-bladewind::button>
                @endif
                @if($canDelete)
                    <form action="{{ route('admin.lost-pets.destroy', $report) }}" method="POST" onsubmit="return confirm('Xác nhận xóa tin thú cưng thất lạc #{{ $report->id }}?');">
                        @csrf @method('DELETE')
                        <x-bladewind::button can_submit="true" color="red" size="tiny">Xóa</x-bladewind::button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có tin báo thất lạc nào.</div>
    @endforelse

    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        @include('admin.partials.pagination', ['paginator' => $lostReports])
    </div>
</div>
@endif
@endsection
