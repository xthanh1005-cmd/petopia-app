@extends('admin.layout')

@section('title', 'Chi tiết bài đăng nhận nuôi — Quản trị Petopia')
@section('header', 'Bài đăng nhận nuôi #' . $post->id)
@section('subheader', 'Người đăng: ' . ($post->user?->full_name ?? '—') . ' · SĐT: ' . $post->contact_phone)

@section('content')
@php
    $adoptPostLabels = ['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'];
    $reqLabels = ['pending' => 'Chờ chủ bài duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy', 'closed' => 'Đã đóng (Vi phạm)'];
    $images = collect($post->images ?? []);
    if ($post->pet && $post->pet->images->count() > 0) {
        $images = $images->merge($post->pet->images->pluck('image_url'))->unique();
    }
    $canDelete = $isAdminOwned || $post->status === 'closed';
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.adoptions.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    <div class="flex flex-wrap items-center gap-2">
        @if($isAdminOwned)
            <a href="{{ route('admin.adoptions.posts.edit', $post) }}">
                <x-bladewind::button type="secondary" size="small">Chỉnh sửa</x-bladewind::button>
            </a>
        @endif
        @if($post->status !== 'closed')
            <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'closed', title: 'Đóng bài đăng nhận nuôi #{{ $post->id }}', desc: 'Nhập lý do đóng/gỡ bài đăng' })">
                Đóng bài vi phạm
            </x-bladewind::button>
        @elseif($isAdminOwned)
            <x-bladewind::button color="green" size="small" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'available', title: 'Mở lại bài đăng #{{ $post->id }}', desc: 'Nhập lý do khôi phục bài đăng' })">
                Mở lại bài đăng
            </x-bladewind::button>
        @endif
        @if($canDelete)
            <form action="{{ route('admin.adoptions.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Xác nhận xóa bài đăng nhận nuôi #{{ $post->id }}?');">
                @csrf @method('DELETE')
                <x-bladewind::button can_submit="true" color="red" size="small">Xóa bài đăng</x-bladewind::button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin thú cưng nhận nuôi">
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <x-bladewind::tag label="{{ $adoptPostLabels[$post->status] ?? $post->status }}" color="{{ $post->status === 'available' ? 'green' : ($post->status === 'pending' ? 'yellow' : ($post->status === 'closed' ? 'red' : 'gray')) }}" />
            @if($isAdminOwned)
                <x-bladewind::tag label="Bài của Admin" color="blue" />
            @endif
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
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100 text-xs">
                <span class="text-slate-500">Chỉ chủ bài đăng mới có quyền duyệt yêu cầu; quản trị viên chỉ có quyền đóng yêu cầu vi phạm (bắt buộc ghi lý do).</span>
                <a href="{{ route('admin.adoptions.index', ['tab' => 'requests']) }}" class="font-semibold text-blue-600 hover:text-blue-700 whitespace-nowrap">
                    Quản lý tất cả yêu cầu &rarr;
                </a>
            </div>
            @forelse($post->requests as $req)
                <div class="py-3 border-b border-slate-100 last:border-0 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-bold text-slate-900">{{ $req->requester?->full_name }} ({{ $req->contact_phone }})</span>
                            <x-bladewind::tag label="{{ $reqLabels[$req->status] ?? $req->status }}" color="{{ $req->status === 'approved' ? 'green' : ($req->status === 'pending' ? 'yellow' : ($req->status === 'closed' ? 'red' : 'gray')) }}" />
                        </div>
                        <p class="text-slate-700">{{ $req->message }}</p>
                        <div class="text-slate-500 mt-1">Chỗ ở: {{ $req->living_conditions ?? '—' }} · Kinh nghiệm: {{ $req->experience ?? '—' }}</div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('admin.adoptions.requests.show', $req) }}">
                            <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                        </a>
                        @if($req->status !== 'closed')
                            <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.adoptions.requests.close', $req) }}', method: 'PATCH', title: 'Đóng yêu cầu nhận nuôi #{{ $req->id }}', desc: 'Nhập lý do bắt buộc khi đóng yêu cầu nhận nuôi này' })">
                                Đóng yêu cầu
                            </x-bladewind::button>
                        @endif
                    </div>
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có đơn xin nhận nuôi nào." />
            @endforelse
        </x-bladewind::card>
    </div>
</div>
@endsection
