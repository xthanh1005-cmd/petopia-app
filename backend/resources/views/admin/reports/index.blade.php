@extends('admin.layout')

@section('title', 'Báo cáo vi phạm — Quản trị Petopia')
@section('header', 'Báo cáo vi phạm')
@section('subheader', 'Trung tâm xử lý an toàn cộng đồng — mọi quyết định đều lưu người xử lý, thời điểm và lý do')

@section('content')
<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm lý do, mô tả chi tiết..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        @php
            $targetLabels = [
                'post' => 'Bài viết',
                'comment' => 'Bình luận',
                'pet_store' => 'Cửa hàng',
                'user' => 'Người dùng',
                'lost_pet_report' => 'Tin thất lạc',
                'adoption_post' => 'Tin nhận nuôi',
            ];
        @endphp
        <select name="target_type" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả đối tượng</option>
            @foreach($targetTypes as $type)
                <option value="{{ $type }}" @selected(request('target_type') === $type)>{{ $targetLabels[$type] ?? $type }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" @selected(request('status') === 'pending')>Chờ xử lý</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Đã xử lý</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Từ chối</option>
        </select>
        @if(request()->hasAny(['q', 'target_type', 'status']) && (request('q') !== '' || request('target_type') || request('status')))
            <a href="{{ route('admin.reports.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                    <th class="py-3 px-4">Đối tượng</th>
                    <th class="py-3 px-4">Lý do & Bằng chứng</th>
                    <th class="py-3 px-4">Người báo cáo</th>
                    <th class="py-3 px-4">Trạng thái</th>
                    <th class="py-3 px-4 text-right">Xử lý</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm">
                @forelse($reports as $report)
                    @php
                        $targetUrl = match($report->target_type) {
                            'post' => route('admin.posts.show', $report->target_id),
                            'comment' => route('admin.comments.index'),
                            'pet_store' => route('admin.stores.show', $report->target_id),
                            'user' => route('admin.users.show', $report->target_id),
                            'lost_pet_report' => route('admin.lost-pets.show', $report->target_id),
                            'adoption_post' => route('admin.adoptions.posts.show', $report->target_id),
                            default => null,
                        };
                    @endphp
                    <tr class="hover:bg-canvas/40">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($targetUrl)
                                <a href="{{ $targetUrl }}" class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-100 font-mono text-xs inline-block">
                                    {{ $targetLabels[$report->target_type] ?? $report->target_type }} #{{ $report->target_id }}
                                </a>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-canvas border border-line font-mono text-xs">
                                    {{ $targetLabels[$report->target_type] ?? $report->target_type }} #{{ $report->target_id }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 max-w-md">
                            <div class="font-semibold text-ink">{{ $report->reason }}</div>
                            <div class="text-xs text-muted mt-0.5">{{ $report->description }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-medium text-ink">{{ $report->reporter?->full_name }}</div>
                            <div class="text-xs text-muted">{{ $report->created_at?->format('d/m/Y H:i') }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            @php
                                $badge = match($report->status) {
                                    'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-stone-100 text-stone-600 border-stone-200',
                                };
                                $reportStatusLabel = match($report->status) {
                                    'resolved' => 'Đã xử lý',
                                    'pending' => 'Chờ xử lý',
                                    'rejected' => 'Từ chối',
                                    default => $report->status,
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $reportStatusLabel }}</span>
                            @if($report->handler)
                                <div class="text-[11px] text-muted mt-1">Bởi: {{ $report->handler->full_name }}</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.reports.show', $report) }}">
                                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                                </a>
                                @if($report->status === 'pending')
                                    <x-bladewind::button color="blue" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'resolved', title: 'Đánh dấu đã xử lý báo cáo #{{ $report->id }}', desc: 'Ghi rõ biện pháp đã thực hiện (cảnh cáo, ẩn nội dung, khóa tài khoản...)' })">
                                        Đã xử lý
                                    </x-bladewind::button>
                                    <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'rejected', title: 'Từ chối báo cáo #{{ $report->id }}', desc: 'Ghi rõ lý do báo cáo không hợp lệ hoặc chưa đủ căn cứ' })">
                                        Từ chối
                                    </x-bladewind::button>
                                @else
                                    <x-bladewind::button type="secondary" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'pending', title: 'Mở lại báo cáo #{{ $report->id }}', desc: 'Nhập lý do mở lại để tiếp tục xác minh' })">
                                        Mở lại
                                    </x-bladewind::button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-sm text-muted">Không có báo cáo vi phạm nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $reports])
</div>
@endsection
