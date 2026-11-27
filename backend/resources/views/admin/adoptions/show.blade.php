@extends('admin.layout')

@section('title', 'Chi tiết bài đăng nhận nuôi — Quản trị Petopia')
@section('header', 'Bài đăng nhận nuôi #' . $post->id)
@section('subheader', 'Người đăng: ' . ($post->user?->full_name ?? '—') . ' · SĐT: ' . $post->contact_phone)

@section('content')
@php
    $adoptPostLabels = ['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'];
    $reqLabels = ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy'];
    $images = collect($post->images ?? []);
    if ($post->pet && $post->pet->images->count() > 0) {
        $images = $images->merge($post->pet->images->pluck('image_url'))->unique();
    }
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.adoptions.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    @if($post->status !== 'closed')
        <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'closed', title: 'Đóng bài đăng nhận nuôi #{{ $post->id }}', desc: 'Nhập lý do đóng/gỡ bài đăng' })">
            Đóng bài vi phạm
        </x-bladewind::button>
    @else
        <x-bladewind::button color="green" size="small" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'available', title: 'Mở lại bài đăng #{{ $post->id }}', desc: 'Nhập lý do khôi phục bài đăng' })">
            Mở lại bài đăng
        </x-bladewind::button>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin thú cưng nhận nuôi">
        <div class="mb-3">
            <x-bladewind::tag label="{{ $adoptPostLabels[$post->status] ?? $post->status }}" color="{{ $post->status === 'available' ? 'green' : ($post->status === 'pending' ? 'yellow' : 'gray') }}" />
        </div>
        <dl class="space-y-2.5 text-xs">
            <div><dt class="text-slate-500">Tiêu đề:</dt><dd class="font-bold text-slate-900">{{ $post->title }}</dd></div>
            <div><dt class="text-slate-500">Loài / Giống:</dt><dd class="font-semibold">{{ $post->species }} · {{ $post->breed ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Độ tuổi:</dt><dd>{{ $post->age_description ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Giới tính:</dt><dd>{{ $post->gender === 'male' ? 'Đực' : ($post->gender === 'female' ? 'Cái' : 'Chưa rõ') }}</dd></div>
            <div><dt class="text-slate-500">Tình trạng sức khỏe:</dt><dd class="text-slate-700">{{ $post->health_status ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Điều kiện nhận nuôi:</dt><dd class="text-slate-700">{{ $post->adoption_conditions ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">SĐT liên hệ:</dt><dd class="font-mono font-bold">{{ $post->contact_phone }}</dd></div>
        </dl>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Hình ảnh thú cưng ({{ $images->count() }} ảnh)">
            @if($images->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($images as $imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $post->title }}" class="w-full h-44 object-cover rounded-xl border border-slate-200">
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Bài đăng chưa có hình ảnh." />
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Mô tả hoàn cảnh & tính cách">
            <p class="text-sm text-slate-700 leading-relaxed">{{ $post->description }}</p>
        </x-bladewind::card>

        <x-bladewind::card title="Danh sách yêu cầu xin nhận nuôi ({{ $post->requests->count() }})">
            @forelse($post->requests as $req)
                <div class="py-3 border-b border-slate-100 last:border-0 text-xs">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-slate-900">{{ $req->requester?->full_name }} ({{ $req->contact_phone }})</span>
                        <x-bladewind::tag label="{{ $reqLabels[$req->status] ?? $req->status }}" color="{{ $req->status === 'approved' ? 'green' : ($req->status === 'pending' ? 'yellow' : 'gray') }}" />
                    </div>
                    <p class="text-slate-700">{{ $req->message }}</p>
                    <div class="text-slate-500 mt-1">Chỗ ở: {{ $req->living_conditions ?? '—' }} · Kinh nghiệm: {{ $req->experience ?? '—' }}</div>
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có đơn xin nhận nuôi nào." />
            @endforelse
        </x-bladewind::card>
    </div>
</div>
@endsection
