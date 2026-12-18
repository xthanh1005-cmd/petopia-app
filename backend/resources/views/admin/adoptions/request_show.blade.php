@extends('admin.layout')

@section('title', 'Chi tiết yêu cầu nhận nuôi #' . $adoptionRequest->id . ' — Quản trị Petopia')
@section('header', 'Yêu cầu xin nhận nuôi #' . $adoptionRequest->id)
@section('subheader', 'Người gửi: ' . ($adoptionRequest->requester?->full_name ?? '—') . ' · SĐT: ' . $adoptionRequest->contact_phone)

@section('content')
@php
    $reqLabels = [
        'pending' => 'Chờ chủ bài duyệt',
        'approved' => 'Đã duyệt',
        'rejected' => 'Từ chối',
        'cancelled' => 'Đã hủy',
        'closed' => 'Đã đóng (Vi phạm)',
    ];
    $livingImages = collect($adoptionRequest->living_images ?? [])->filter()->values();
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.adoptions.index', ['tab' => 'requests']) }}">
            <x-bladewind::button type="secondary" size="small">&larr; Danh sách yêu cầu</x-bladewind::button>
        </a>
        @if($adoptionRequest->adoptionPost)
            <a href="{{ route('admin.adoptions.posts.show', $adoptionRequest->adoptionPost) }}">
                <x-bladewind::button type="secondary" size="small">Xem bài đăng liên quan</x-bladewind::button>
            </a>
        @endif
    </div>

    @if($adoptionRequest->status !== 'closed')
        <x-bladewind::button color="red" size="small" onclick="openReasonModal({ action: '{{ route('admin.adoptions.requests.close', $adoptionRequest) }}', method: 'PATCH', title: 'Đóng yêu cầu nhận nuôi #{{ $adoptionRequest->id }}', desc: 'Chỉ chủ bài đăng mới có quyền duyệt đơn. Quản trị viên đóng yêu cầu khi có vi phạm (bắt buộc ghi lý do).' })">
            Đóng yêu cầu nhận nuôi
        </x-bladewind::button>
    @endif
</div>

<div class="px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
    <strong>Nguyên tắc vận hành:</strong> Chỉ chủ bài đăng mới có quyền duyệt hoặc từ chối yêu cầu nhận nuôi. Quản trị viên không can thiệp kết quả duyệt, chỉ có quyền đóng yêu cầu khi phát hiện vi phạm và bắt buộc ghi rõ lý do.
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin người xin nhận nuôi">
        <div class="mb-3">
            <x-bladewind::tag label="{{ $reqLabels[$adoptionRequest->status] ?? $adoptionRequest->status }}"
                              color="{{ $adoptionRequest->status === 'approved' ? 'green' : ($adoptionRequest->status === 'pending' ? 'yellow' : ($adoptionRequest->status === 'closed' ? 'red' : 'gray')) }}" />
        </div>
        <dl class="space-y-2.5 text-xs">
            <div><dt class="text-slate-500">Họ tên:</dt><dd class="font-bold text-slate-900">{{ $adoptionRequest->requester?->full_name ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Email:</dt><dd>{{ $adoptionRequest->requester?->email ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">SĐT liên hệ:</dt><dd class="font-mono font-bold">{{ $adoptionRequest->contact_phone }}</dd></div>
            <div><dt class="text-slate-500">Điều kiện chỗ ở:</dt><dd class="text-slate-700">{{ $adoptionRequest->living_conditions ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Kinh nghiệm nuôi thú cưng:</dt><dd class="text-slate-700">{{ $adoptionRequest->experience ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Thời gian gửi:</dt><dd class="font-mono">{{ $adoptionRequest->created_at?->format('d/m/Y H:i') }}</dd></div>
        </dl>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Bài đăng xin nhận nuôi">
            @if($adoptionRequest->adoptionPost)
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div>
                        <div class="font-bold text-sm text-slate-900">{{ $adoptionRequest->adoptionPost->title }}</div>
                        <div class="text-slate-500 mt-1">
                            Chủ bài đăng: <strong>{{ $adoptionRequest->adoptionPost->user?->full_name ?? '—' }}</strong>
                            · {{ $adoptionRequest->adoptionPost->species }}
                            · {{ $adoptionRequest->adoptionPost->breed ?? '—' }}
                        </div>
                    </div>
                    <a href="{{ route('admin.adoptions.posts.show', $adoptionRequest->adoptionPost) }}" class="text-blue-600 font-semibold hover:underline">
                        Mở bài đăng #{{ $adoptionRequest->adoptionPost->id }} &rarr;
                    </a>
                </div>
            @else
                <p class="text-xs text-slate-500">Bài đăng không còn tồn tại.</p>
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Lời nhắn gửi chủ bài đăng">
            <p class="text-sm text-slate-700 leading-relaxed">{{ $adoptionRequest->message }}</p>
        </x-bladewind::card>

        <x-bladewind::card title="Hình ảnh nơi ở người xin nhận nuôi ({{ $livingImages->count() }} ảnh)">
            @if($livingImages->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($livingImages as $imgUrl)
                        <a href="{{ $imgUrl }}" target="_blank" rel="noopener noreferrer" class="block">
                            <img src="{{ $imgUrl }}" alt="Hình ảnh nơi ở" class="w-full h-44 object-cover rounded-xl border border-slate-200 hover:opacity-90 transition-opacity">
                        </a>
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Người yêu cầu chưa đính kèm hình ảnh nơi ở." />
            @endif
        </x-bladewind::card>
    </div>
</div>
@endsection
