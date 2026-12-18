@extends('admin.layout')

@section('title', 'Nhận nuôi thú cưng — Quản trị Petopia')
@section('header', 'Nhận nuôi thú cưng')
@section('subheader', 'Quản lý bài đăng cho nhận nuôi; chỉ chủ bài đăng mới có quyền duyệt yêu cầu nhận nuôi (Admin chỉ đóng yêu cầu vi phạm)')

@section('content')
@if($isTrash)
    @include('admin.partials.trash', ['trashItems' => $adoptionPosts, 'restoreRoute' => 'admin.adoptions.posts.restore', 'forceRoute' => 'admin.adoptions.posts.force-delete', 'activeUrl' => route('admin.adoptions.index', ['tab' => 'posts'])])
@else
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.adoptions.index', ['tab' => 'posts']) }}"
           class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'posts' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
            Bài đăng cho nhận nuôi ({{ $adoptionPosts->total() }})
        </a>
        <a href="{{ route('admin.adoptions.index', ['tab' => 'requests']) }}"
           class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'requests' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
            Yêu cầu xin nhận nuôi ({{ $adoptionRequests->total() }})
        </a>
    </div>

    <a href="{{ route('admin.adoptions.posts.create') }}">
        <x-bladewind::button color="blue" size="small">+ Đăng bài nhận nuôi</x-bladewind::button>
    </a>
    <a href="{{ route('admin.adoptions.trash') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-stone-600 hover:bg-slate-50">🗑 Thùng rác bài đăng</a>
</div>

<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.adoptions.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)"
               placeholder="{{ $tab === 'posts' ? 'Tìm tiêu đề, giống thú cưng...' : 'Tìm người xin nhận nuôi, SĐT, bài đăng...' }}"
               class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            @if($tab === 'posts')
                @foreach(['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'] as $st => $label)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $label }}</option>
                @endforeach
            @else
                @foreach(['pending' => 'Chờ chủ bài duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy', 'closed' => 'Đã đóng (Vi phạm)'] as $st => $label)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $label }}</option>
                @endforeach
            @endif
        </select>
        @if(request()->filled('q') || request()->filled('status'))
            <a href="{{ route('admin.adoptions.index', ['tab' => $tab]) }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

@if($tab === 'posts')
    <div class="space-y-3">
        @php $adoptPostLabels = ['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng']; @endphp
        @forelse($adoptionPosts as $post)
            @php
                $isAdminOwned = $post->user_id === auth()->id() || $post->user?->role?->slug === 'admin';
                $canDelete = $isAdminOwned || $post->status === 'closed';
            @endphp
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->status === 'available' ? 'bg-emerald-50 text-emerald-700' : ($post->status === 'closed' ? 'bg-rose-50 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                            {{ $adoptPostLabels[$post->status] ?? $post->status }}
                        </span>
                        @if($isAdminOwned)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700">Admin đăng</span>
                        @endif
                        <span class="font-semibold text-sm text-ink">{{ $post->title }}</span>
                    </div>
                    <p class="text-xs text-stone-600">{{ $post->description }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>{{ $post->species }} · {{ $post->breed ?? '—' }} · {{ $post->age_description }}</span>
                        <span>Người đăng: <strong>{{ $post->user?->full_name }}</strong></span>
                        <span class="font-mono">{{ $post->requests_count }} yêu cầu nhận nuôi</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                    <a href="{{ route('admin.adoptions.posts.show', $post) }}">
                        <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                    </a>
                    @if($isAdminOwned)
                        <a href="{{ route('admin.adoptions.posts.edit', $post) }}">
                            <x-bladewind::button type="secondary" size="tiny">Chỉnh sửa</x-bladewind::button>
                        </a>
                    @endif
                    @if($post->status !== 'closed')
                        <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'closed', title: 'Đóng bài đăng nhận nuôi #{{ $post->id }}', desc: 'Nhập lý do đóng/gỡ bài đăng (mua bán trá hình, vi phạm...)' })">
                            Đóng bài vi phạm
                        </x-bladewind::button>
                    @elseif($isAdminOwned)
                        <x-bladewind::button color="green" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'available', title: 'Mở lại bài đăng #{{ $post->id }}', desc: 'Nhập lý do khôi phục bài đăng nhận nuôi' })">
                            Mở lại
                        </x-bladewind::button>
                    @endif
                    @if($canDelete)
                        <form action="{{ route('admin.adoptions.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Xác nhận xóa bài đăng nhận nuôi #{{ $post->id }}?');">
                            @csrf @method('DELETE')
                            <x-bladewind::button can_submit="true" color="red" size="tiny">Xóa</x-bladewind::button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có bài đăng nhận nuôi nào.</div>
        @endforelse
        <div class="bg-surface border border-line rounded-2xl overflow-hidden">
            @include('admin.partials.pagination', ['paginator' => $adoptionPosts])
        </div>
    </div>
@else
    <div class="mb-4 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs">
        <strong>Nguyên tắc vận hành:</strong> Chỉ chủ bài đăng mới có quyền duyệt hoặc từ chối yêu cầu nhận nuôi. Quản trị viên không can thiệp kết quả duyệt, chỉ có quyền đóng yêu cầu khi phát hiện vi phạm và bắt buộc ghi rõ lý do.
    </div>
    <div class="space-y-3">
        @php $reqLabels = ['pending' => 'Chờ chủ bài duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy', 'closed' => 'Đã đóng (Vi phạm)']; @endphp
        @forelse($adoptionRequests as $req)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-mono text-xs text-muted">#{{ $req->id }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $req->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($req->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($req->status === 'closed' ? 'bg-rose-50 text-rose-700' : 'bg-stone-100 text-stone-600')) }}">
                            {{ $reqLabels[$req->status] ?? $req->status }}
                        </span>
                        <span class="font-semibold text-sm text-ink">{{ $req->requester?->full_name }}</span>
                        <span class="text-xs text-muted">xin nhận nuôi:</span>
                        <span class="text-xs font-semibold text-accent">{{ $req->adoptionPost?->title }}</span>
                    </div>
                    <p class="text-xs text-stone-700 mt-1">{{ $req->message }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>Chủ bài đăng: <strong>{{ $req->adoptionPost?->user?->full_name }}</strong></span>
                        <span>Chỗ ở: {{ $req->living_conditions ?? '—' }}</span>
                        <span>Kinh nghiệm: {{ $req->experience ?? '—' }}</span>
                        <span class="font-mono">SĐT: {{ $req->contact_phone }}</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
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
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có yêu cầu nhận nuôi nào.</div>
        @endforelse
        <div class="bg-surface border border-line rounded-2xl overflow-hidden">
            @include('admin.partials.pagination', ['paginator' => $adoptionRequests])
        </div>
    </div>
@endif
@endif
@endsection
