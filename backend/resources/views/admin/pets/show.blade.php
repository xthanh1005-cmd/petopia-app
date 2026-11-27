@extends('admin.layout')

@section('title', 'Chi tiết thú cưng — Quản trị Petopia')
@section('header', 'Hồ sơ thú cưng: ' . $pet->name)
@section('subheader', $pet->species . ' · ' . ($pet->breed ?? 'Không rõ giống') . ' · Chủ nuôi: ' . ($pet->user?->full_name ?? '—'))

@section('content')
@php
    $petLabels = ['active' => 'Đang nuôi', 'lost' => 'Thất lạc', 'adopted' => 'Đã nhận nuôi', 'deceased' => 'Đã mất'];
    $genderLabel = match($pet->gender) {
        'male' => 'Đực',
        'female' => 'Cái',
        'unknown' => 'Chưa rõ (Không bắt buộc)',
        default => 'Chưa rõ (Không bắt buộc)',
    };
    $gallery = collect();
    if ($pet->avatar) $gallery->push(['url' => $pet->avatar, 'caption' => 'Ảnh đại diện']);
    foreach ($pet->images as $img) {
        if ($img->image_url !== $pet->avatar) {
            $gallery->push(['url' => $img->image_url, 'caption' => $img->caption]);
        }
    }
    $activeLost = $pet->lostReports->firstWhere('status', 'lost');
@endphp

<div class="flex items-center justify-between gap-3">
    <a href="{{ route('admin.pets.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại danh sách</x-bladewind::button>
    </a>
    @if($pet->status === 'lost' && $activeLost)
        <a href="{{ route('admin.lost-pets.show', $activeLost) }}">
            <x-bladewind::button color="red" size="small">Xem tin thất lạc đang mở &rarr;</x-bladewind::button>
        </a>
    @endif
</div>

@if($pet->status === 'lost' && !$activeLost)
    <div id="publish-lost">
        <x-bladewind::card title="⚠️ Thú cưng đang bị thất lạc — Hỗ trợ đăng tin tìm giúp chủ">
            <p class="text-xs text-slate-600 mb-4">
                Chủ nuôi đã đánh dấu bé <strong>{{ $pet->name }}</strong> ở trạng thái <strong>Thất lạc</strong>. Admin có thể đăng bài tìm kiếm công khai giúp chủ nuôi từ thông tin hồ sơ dưới đây:
            </p>
            <form action="{{ route('admin.pets.lost-report', $pet) }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tiêu đề tin tìm kiếm</label>
                        <input type="text" name="title" required
                               value="Tìm {{ mb_strtolower($pet->species) }} {{ $pet->name }} ({{ $pet->breed ?? 'không rõ giống' }}) thất lạc"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">SĐT liên hệ của chủ nuôi</label>
                        <input type="text" name="contact_phone" required
                               value="{{ $pet->user?->phone ?? '' }}"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Khu vực / Địa chỉ nhìn thấy lần cuối</label>
                    <input type="text" name="last_seen_address" required
                           value="{{ $pet->user?->address ?? '' }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Đặc điểm nhận dạng</label>
                    <textarea name="description" rows="2" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm">{{ $pet->description ?: ($pet->species . ' màu ' . ($pet->color ?? 'chưa rõ')) }}</textarea>
                </div>
                <div class="flex justify-end">
                    <x-bladewind::button can_submit="true" color="red" size="small">Đăng tin tìm giúp chủ</x-bladewind::button>
                </div>
            </form>
        </x-bladewind::card>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <x-bladewind::card title="Thông tin cơ bản & Thể trạng">
        <div class="flex items-center justify-between mb-3">
            <span class="font-bold text-lg text-slate-900">{{ $pet->name }}</span>
            <x-bladewind::tag label="{{ $petLabels[$pet->status] ?? $pet->status }}" color="{{ $pet->status === 'active' ? 'green' : ($pet->status === 'lost' ? 'red' : 'gray') }}" />
        </div>
        <dl class="space-y-2.5 text-xs border-t border-slate-100 pt-3">
            <div class="flex justify-between"><dt class="text-slate-500">Loài:</dt><dd class="font-semibold">{{ $pet->species }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Giống:</dt><dd>{{ $pet->breed ?? 'Chưa cập nhật' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Giới tính:</dt><dd class="font-semibold text-blue-700">{{ $genderLabel }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Cân nặng:</dt><dd class="font-mono font-semibold">{{ $pet->weight ? $pet->weight . ' kg' : 'Chưa cập nhật (Không bắt buộc)' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Chiều cao:</dt><dd class="font-mono font-semibold">{{ $pet->height ? $pet->height . ' cm' : 'Chưa cập nhật (Không bắt buộc)' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Màu lông:</dt><dd>{{ $pet->color ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Ngày sinh:</dt><dd class="font-mono">{{ $pet->date_of_birth ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Chủ sở hữu:</dt><dd><a href="{{ route('admin.users.show', $pet->user) }}" class="text-blue-600 font-semibold hover:underline">{{ $pet->user?->full_name }}</a></dd></div>
        </dl>
        <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-600">
            <div class="font-semibold text-slate-800 mb-1">Mô tả tính cách:</div>
            {{ $pet->description ?? 'Chưa có mô tả.' }}
        </div>
    </x-bladewind::card>

    <div class="lg:col-span-2 space-y-5">
        <x-bladewind::card title="Hình ảnh thú cưng ({{ $gallery->count() }} ảnh)">
            @if($gallery->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($gallery as $item)
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ $item['url'] }}" alt="{{ $pet->name }}" class="w-full h-40 object-cover">
                            @if(!empty($item['caption']))
                                <div class="px-2.5 py-1.5 text-[11px] text-slate-600 truncate">{{ $item['caption'] }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <x-bladewind::empty-state message="Chưa có hình ảnh nào." />
            @endif
        </x-bladewind::card>

        <x-bladewind::card title="Hồ sơ sức khỏe chi tiết (Chỉ xem — {{ $pet->healthRecords->count() }})">
            <div class="mb-4 p-3 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div><span class="text-slate-500">Giới tính:</span><div class="font-bold text-slate-900 mt-0.5">{{ $genderLabel }}</div></div>
                <div><span class="text-slate-500">Cân nặng:</span><div class="font-mono font-bold text-slate-900 mt-0.5">{{ $pet->weight ? $pet->weight.' kg' : 'Không bắt buộc' }}</div></div>
                <div><span class="text-slate-500">Chiều cao:</span><div class="font-mono font-bold text-slate-900 mt-0.5">{{ $pet->height ? $pet->height.' cm' : 'Không bắt buộc' }}</div></div>
                <div><span class="text-slate-500">Trạng thái:</span><div class="font-bold text-slate-900 mt-0.5">{{ $petLabels[$pet->status] ?? $pet->status }}</div></div>
            </div>

            @forelse($pet->healthRecords as $hr)
                <div class="p-3.5 rounded-xl border border-slate-200 mb-2.5 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-semibold text-sm text-slate-900">{{ $hr->title }}</span>
                        <span class="font-mono text-xs text-slate-500">Ngày: {{ $hr->record_date }}</span>
                    </div>
                    <div class="text-xs text-blue-600 font-medium mt-0.5">Phòng khám / Nơi thực hiện: {{ $hr->clinic_name ?? '—' }}</div>
                    <p class="text-xs text-slate-600 mt-1">{{ $hr->description }}</p>
                    @if($hr->next_due_date)
                        <div class="text-[11px] font-mono text-amber-700 mt-1">Hẹn tái khám / nhắc lại: {{ $hr->next_due_date }}</div>
                    @endif
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có hồ sơ sức khỏe nào." />
            @endforelse
        </x-bladewind::card>

        <x-bladewind::card title="Lịch nhắc chăm sóc (Chỉ xem — {{ $pet->reminders->count() }})">
            @forelse($pet->reminders as $rem)
                <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 text-xs">
                    <div>
                        <div class="font-semibold text-slate-900">{{ $rem->title }}</div>
                        <div class="text-slate-500">{{ $rem->note }}</div>
                    </div>
                    <div class="text-right shrink-0 ml-3">
                        <div class="font-mono text-slate-700">{{ $rem->reminder_date }}</div>
                        <x-bladewind::tag label="{{ $rem->status === 'completed' ? 'Hoàn thành' : 'Đang chờ' }}" color="{{ $rem->status === 'completed' ? 'green' : 'yellow' }}" />
                    </div>
                </div>
            @empty
                <x-bladewind::empty-state message="Chưa có lịch nhắc nào." />
            @endforelse
        </x-bladewind::card>
    </div>
</div>
@endsection
