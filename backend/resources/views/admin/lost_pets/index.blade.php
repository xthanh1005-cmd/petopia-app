@extends('admin.layout')

@section('title', 'Thú cưng thất lạc — Quản trị Petopia')
@section('header', 'Thú cưng thất lạc')
@section('subheader', 'Xác minh tin đáng ngờ hoặc lừa đảo; chỉ chuyển trạng thái khi có căn cứ từ người đăng')

@section('content')
<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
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

<div class="space-y-3">
    @php $lostLabels = ['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng']; @endphp
    @forelse($lostReports as $report)
        <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $report->status === 'lost' ? 'bg-rose-100 text-rose-700' : ($report->status === 'found' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600') }}">
                        {{ $lostLabels[$report->status] ?? $report->status }}
                    </span>
                    <span class="font-semibold text-sm text-ink">{{ $report->title }}</span>
                </div>
                <p class="text-xs text-stone-600">{{ $report->description }}</p>
                <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                    <span>Người đăng: <strong>{{ $report->user?->full_name }}</strong></span>
                    <span>Loài: <strong>{{ $report->species }}</strong> ({{ $report->breed ?? '—' }})</span>
                    <span>Vị trí: {{ $report->last_seen_address }}</span>
                    <span class="font-mono">SĐT: {{ $report->contact_phone }}</span>
                    @if($report->reward > 0)
                        <span class="font-mono text-accent font-semibold">Hậu tạ: {{ number_format($report->reward) }}đ</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <a href="{{ route('admin.lost-pets.show', $report) }}">
                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                </a>
                @if($report->status === 'lost')
                    <x-bladewind::button color="green" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'found', title: 'Đánh dấu đã tìm thấy #{{ $report->id }}', desc: 'Chỉ chuyển khi có xác nhận từ người đăng hoặc bằng chứng rõ ràng' })">
                        Đã tìm thấy
                    </x-bladewind::button>
                    <x-bladewind::button type="secondary" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'closed', title: 'Đóng tin thất lạc #{{ $report->id }}', desc: 'Nhập lý do đóng tin (hết hạn, vi phạm, tin giả mạo...)' })">
                        Đóng tin
                    </x-bladewind::button>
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
@endsection
