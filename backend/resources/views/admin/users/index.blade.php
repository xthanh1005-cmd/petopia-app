@extends('admin.layout')

@section('title', 'Quản lý Người dùng — Quản trị Petopia')
@section('header', 'Người dùng')
@section('subheader', 'Quản lý tài khoản, trạng thái hoạt động và phân quyền vai trò')

@section('content')
@php $isSuperAdmin = auth()->user()?->role?->slug === 'admin'; @endphp

<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)"
               placeholder="Tìm tên, email, số điện thoại..."
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="role_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả vai trò</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(request('role_id') == $role->id)>{{ $role->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Hoạt động</option>
            <option value="blocked" @selected(request('status') === 'blocked')>Đã khóa</option>
            <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
        </select>
        @if(request()->hasAny(['q', 'role_id', 'status']) && (request('q') !== '' || request('role_id') || request('status')))
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                    <th class="py-3 px-4 whitespace-nowrap">Người dùng</th>
                    <th class="py-3 px-4 whitespace-nowrap">Liên hệ</th>
                    <th class="py-3 px-4 whitespace-nowrap">Vai trò</th>
                    <th class="py-3 px-4 text-center whitespace-nowrap">Dữ liệu</th>
                    <th class="py-3 px-4 whitespace-nowrap">Trạng thái</th>
                    <th class="py-3 px-4 text-right whitespace-nowrap">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-sm">
                @forelse($users as $user)
                    <tr class="hover:bg-canvas/40">
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @include('admin.partials.user_avatar', ['user' => $user, 'size' => 'w-9 h-9 text-xs'])
                                <div>
                                    <div class="font-semibold text-ink whitespace-nowrap">{{ $user->full_name }}</div>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="text-xs text-muted font-mono">#{{ $user->id }}</span>
                                        @if($user->id === auth()->id() && $user->role?->slug === 'admin')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">Đang đăng nhập</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-medium text-ink">{{ $user->email }}</div>
                            <div class="text-xs text-muted font-mono">{{ $user->phone ?? '—' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($isSuperAdmin && $user->id !== auth()->id() && $user->role?->slug !== 'admin')
                                <form action="{{ route('admin.users.role', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('Xác nhận thay đổi vai trò cho {{ addslashes($user->full_name) }}?')">
                                    @csrf @method('PATCH')
                                    <select name="role_id" onchange="this.form.requestSubmit()" class="min-w-[160px] px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-xs font-medium text-slate-800">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-canvas border border-line text-xs font-medium text-stone-700 whitespace-nowrap inline-block">
                                    {{ $user->role?->name ?? 'Chưa gán' }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center font-mono text-xs text-stone-600 whitespace-nowrap">
                            @php $rSlug = $user->role?->slug; @endphp
                            @if($rSlug === 'admin')
                                <span class="text-slate-400 italic">Tài khoản quản trị</span>
                            @elseif($rSlug === 'store_owner')
                                {{ $user->pet_stores_count }} cửa hàng · {{ $user->posts_count }} bài viết
                            @elseif($rSlug === 'veterinarian')
                                {{ $user->posts_count }} bài tư vấn
                            @elseif($rSlug === 'caretaker')
                                {{ $user->posts_count }} bài chia sẻ chăm sóc
                            @else
                                {{ $user->pets_count }} thú cưng · {{ $user->posts_count }} bài viết
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @php
                                $badge = match($user->status) {
                                    'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'blocked' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                                $statusLabel = match($user->status) {
                                    'active' => 'Hoạt động',
                                    'blocked' => 'Đã khóa',
                                    'pending' => 'Chờ duyệt',
                                    default => $user->status,
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap inline-block {{ $badge }}">{{ $statusLabel }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.users.show', $user) }}">
                                    <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                                </a>
                                @if($user->role?->slug !== 'admin' && $user->id !== auth()->id())
                                    @if($user->status === 'active')
                                        <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.users.status', $user) }}', status: 'blocked', title: 'Khóa tài khoản người dùng', desc: '{{ addslashes($user->full_name) }} ({{ $user->email }})' })">
                                            Khóa
                                        </x-bladewind::button>
                                    @else
                                        <form action="{{ route('admin.users.status', $user) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="active">
                                            <x-bladewind::button can_submit="true" color="green" size="tiny">Mở khóa</x-bladewind::button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-sm text-muted">Không tìm thấy người dùng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $users])
</div>
@endsection
