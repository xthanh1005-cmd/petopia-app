@extends('admin.layout')

@section('title', 'Chi tiết báo cáo vi phạm — Quản trị Petopia')
@section('header', 'Báo cáo vi phạm #' . $report->id)
@section('subheader', 'Người báo cáo: ' . ($report->reporter?->full_name ?? '—'))

@section('content')
@php
    $targetLabels = ['post' => 'Bài viết', 'comment' => 'Bình luận', 'pet_store' => 'Cửa hàng', 'user' => 'Người dùng', 'lost_pet_report' => 'Tin thất lạc', 'adoption_post' => 'Tin nhận nuôi'];
    $statusLabel = match($report->status) { 'resolved' => 'Đã xử lý', 'pending' => 'Chờ xử lý', 'rejected' => 'Từ chối', default => $report->status };
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.reports.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    <div class="flex items-center gap-2">
        @if($report->status === 'pending')
            <x-bladewind::button color="blue" size="small" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'resolved', title: 'Đánh dấu đã xử lý #{{ $report->id }}', desc: 'Ghi rõ biện pháp đã thực hiện' })">
                Đã xử lý
            </x-bladewind::button>
            <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'rejected', title: 'Từ chối báo cáo #{{ $report->id }}', desc: 'Ghi rõ lý do từ chối' })">
                Từ chối
            </x-bladewind::button>
        @else
            <x-bladewind::button type="secondary" size="small" onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'pending', title: 'Mở lại báo cáo #{{ $report->id }}', desc: 'Nhập lý do mở lại để tiếp tục xác minh' })">
                Mở lại chờ xử lý
            </x-bladewind::button>
        @endif
    </div>
</div>

<x-bladewind::card title="Thông tin chi tiết báo cáo">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs mb-4">
        <div><span class="text-slate-500">Đối tượng bị báo cáo:</span><div class="font-mono font-bold text-sm mt-0.5">{{ $targetLabels[$report->target_type] ?? $report->target_type }} #{{ $report->target_id }}</div></div>
        <div><span class="text-slate-500">Trạng thái:</span><div class="mt-0.5"><x-bladewind::tag label="{{ $statusLabel }}" color="{{ $report->status === 'resolved' ? 'green' : ($report->status === 'pending' ? 'yellow' : 'gray') }}" /></div></div>
        <div><span class="text-slate-500">Người báo cáo:</span><div class="font-semibold mt-0.5">{{ $report->reporter?->full_name }} ({{ $report->reporter?->email }})</div></div>
        <div><span class="text-slate-500">Thời gian gửi:</span><div class="font-mono mt-0.5">{{ $report->created_at?->format('d/m/Y H:i:s') }}</div></div>
    </div>

    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-sm">
        <div class="font-bold text-slate-900">Lý do: {{ $report->reason }}</div>
        <div class="text-slate-700">{{ $report->description }}</div>
    </div>

    @if($report->handler)
        <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600">
            Người xử lý: <strong>{{ $report->handler->full_name }}</strong> lúc <span class="font-mono">{{ $report->handled_at }}</span>
        </div>
    @endif
</x-bladewind::card>
@endsection
