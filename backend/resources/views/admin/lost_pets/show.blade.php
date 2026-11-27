@extends('admin.layout')

@section('title', 'Chi tiết tin thất lạc — Quản trị Petopia')
@section('header', 'Tin báo thú cưng thất lạc #' . $report->id)
@section('subheader', 'Người đăng: ' . ($report->user?->full_name ?? '—') . ' · SĐT: ' . $report->contact_phone)

@section('content')
@php
    $lostLabels = ['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng'];
    $images = collect($report->images ?? []);
    if ($report->pet && $report->pet->images->count() > 0) {
        $images = $images->merge($report->pet->images->pluck('image_url'))->unique();
    }
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.lost-pets.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    @if($report->status === 'lost')
        <div class="flex items-center gap-2">
            <x-bladewind::button color="green" size="small" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'found', title: 'Đánh dấu đã tìm thấy #{{ $report->id }}', desc: 'Chỉ chuyển khi có xác nhận từ người đăng' })">
                Đã tìm thấy
            </x-bladewind::button>
            <x-bladewind::button type="secondary" size="small" onclick="openReasonModal({ action: '{{ route('admin.lost-pets.status', $report) }}', status: 'closed', title: 'Đóng tin thất lạc #{{ $report->id }}', desc: 'Nhập lý do đóng tin' })">
                Đóng tin
            </x-bladewind::button>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin tin báo">
        <div class="mb-3">
            <x-bladewind::tag label="{{ $lostLabels[$report->status] ?? $report->status }}" color="{{ $report->status === 'lost' ? 'red' : ($report->status === 'found' ? 'green' : 'gray') }}" />
        </div>
        <dl class="space-y-2.5 text-xs">
            <div><dt class="text-slate-500">Tiêu đề:</dt><dd class="font-bold text-slate-900">{{ $report->title }}</dd></div>
            <div><dt class="text-slate-500">Loài / Giống:</dt><dd class="font-semibold">{{ $report->species }} · {{ $report->breed ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Địa điểm nhìn thấy lần cuối:</dt><dd>{{ $report->last_seen_address }}</dd></div>
            <div><dt class="text-slate-500">Thời điểm thất lạc:</dt><dd class="font-mono">{{ $report->lost_date }}</dd></div>
            <div><dt class="text-slate-500">SĐT liên hệ:</dt><dd class="font-mono font-bold">{{ $report->contact_phone }}</dd></div>
            <div><dt class="text-slate-500">Tiền hậu tạ:</dt><dd class="font-mono font-bold text-blue-600">{{ $report->reward > 0 ? number_format($report->reward).'đ' : 'Không có' }}</dd></div>
        </dl>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Hình ảnh nhận dạng ({{ $images->count() }} ảnh)">
            @if($images->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($images as $imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $report->title }}" class="w-full h-44 object-cover rounded-xl border border-slate-200">
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Tin báo chưa có hình ảnh." />
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Đặc điểm nhận dạng chi tiết">
            <p class="text-sm text-slate-700 leading-relaxed">{{ $report->description }}</p>
        </x-bladewind::card>
    </div>
</div>
@endsection
