@extends('admin.layout')

@section('title', 'Quản lý Thú cưng — Quản trị Petopia')
@section('header', 'Hồ sơ Thú cưng')
@section('subheader', 'Chỉ xem thông tin chăm sóc/sức khỏe; chỉ can thiệp trạng thái khi có lý do hợp lệ')

@section('content')
<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.pets.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm tên thú cưng, giống loài, màu lông..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="species" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả loài</option>
            @foreach($speciesList as $sp)
                <option value="{{ $sp }}" @selected(request('species') === $sp)>{{ $sp }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Đang nuôi</option>
            <option value="lost" @selected(request('status') === 'lost')>Thất lạc</option>
            <option value="adopted" @selected(request('status') === 'adopted')>Đã nhận nuôi</option>
            <option value="deceased" @selected(request('status') === 'deceased')>Đã mất</option>
        </select>
        @if(request()->hasAny(['q', 'species', 'status']) && (request('q') !== '' || request('species') || request('status')))
            <a href="{{ route('admin.pets.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                    <th class="py-3 px-4 whitespace-nowrap">Thú cưng</th>
                    <th class="py-3 px-4 whitespace-nowrap">Loài / Giống</th>
                    <th class="py-3 px-4 whitespace-nowrap">Chủ sở hữu</th>
                    <th class="py-3 px-4 text-center whitespace-nowrap">Sức khỏe (Chỉ xem)</th>
                    <th class="py-3 px-4 whitespace-nowrap">Trạng thái</th>
                    <th class="py-3 px-4 text-right whitespace-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm">
                @php
                    $petLabels = ['active' => 'Đang nuôi', 'lost' => 'Thất lạc', 'adopted' => 'Đã nhận nuôi', 'deceased' => 'Đã mất'];
                @endphp
                @forelse($pets as $pet)
                    <tr class="hover:bg-canvas/40">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $pet->avatar ?: ($pet->images->first()?->image_url ?: 'https://ui-avatars.com/api/?name='.urlencode($pet->name)) }}"
                                     alt="{{ $pet->name }}" class="w-10 h-10 rounded-xl object-cover border border-line shrink-0">
                                <div>
                                    <div class="font-semibold text-ink">{{ $pet->name }}</div>
                                    <div class="text-xs text-muted">{{ $pet->weight ? $pet->weight.' kg' : '—' }} · {{ $pet->color ?? '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-semibold text-ink">{{ $pet->species }}</div>
                            <div class="text-xs text-muted">{{ $pet->breed ?? 'Không rõ' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-medium text-ink">{{ $pet->user?->full_name ?? '—' }}</div>
                            <div class="text-xs text-muted font-mono">{{ $pet->user?->phone }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono text-xs text-stone-600">
                            {{ $pet->health_records_count }} hồ sơ · {{ $pet->reminders_count }} lịch nhắc
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-canvas border-line whitespace-nowrap inline-block">
                                {{ $petLabels[$pet->status] ?? $pet->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            @php $activeLost = $pet->lostReports->firstWhere('status', 'lost'); @endphp
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.pets.show', $pet) }}">
                                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                                </a>
                                @if($pet->status === 'lost')
                                    @if($activeLost)
                                        <a href="{{ route('admin.lost-pets.show', $activeLost) }}">
                                            <x-bladewind::button color="red" size="tiny">Xem tin đang tìm</x-bladewind::button>
                                        </a>
                                    @else
                                        <a href="{{ route('admin.pets.show', $pet) }}#publish-lost">
                                            <x-bladewind::button color="red" size="tiny">Đăng tin tìm giúp chủ</x-bladewind::button>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-sm text-muted">Không có thú cưng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $pets])
</div>
@endsection
