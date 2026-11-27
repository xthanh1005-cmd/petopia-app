@extends('admin.layout')

@section('title', 'Nhận nuôi thú cưng — Quản trị Petopia')
@section('header', 'Nhận nuôi thú cưng')
@section('subheader', 'Kiểm duyệt bài đăng cho nhận nuôi; chủ bài đăng tự quyết định đơn xin nhận nuôi (Admin chỉ can thiệp ngoại lệ)')

@section('content')
<div class="flex flex-wrap items-center gap-2 mb-5">
    <a href="{{ route('admin.adoptions.index', ['tab' => 'posts']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'posts' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
        Bài đăng cho nhận nuôi ({{ $adoptionPosts->total() }})
    </a>
    <a href="{{ route('admin.adoptions.index', ['tab' => 'requests']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'requests' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
        Yêu cầu xin nhận nuôi ({{ $adoptionRequests->total() }})
    </a>
</div>

@if($tab === 'posts')
    <div class="space-y-3">
        @php $adoptPostLabels = ['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng']; @endphp
        @forelse($adoptionPosts as $post)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->status === 'available' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $adoptPostLabels[$post->status] ?? $post->status }}
                        </span>
                        <span class="font-semibold text-sm text-ink">{{ $post->title }}</span>
                    </div>
                    <p class="text-xs text-stone-600">{{ $post->description }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>{{ $post->species }} · {{ $post->breed ?? '—' }} · {{ $post->age_description }}</span>
                        <span>Người đăng: <strong>{{ $post->user?->full_name }}</strong></span>
                        <span class="font-mono">{{ $post->requests_count }} yêu cầu nhận nuôi</span>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <a href="{{ route('admin.adoptions.posts.show', $post) }}">
                        <x-bladewind::button type="secondary" size="tiny">Xem chi tiết</x-bladewind::button>
                    </a>
                    @if($post->status !== 'closed')
                        <x-bladewind::button color="red" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'closed', title: 'Đóng bài đăng nhận nuôi #{{ $post->id }}', desc: 'Nhập lý do đóng/gỡ bài đăng (mua bán trá hình, vi phạm...)' })">
                            Đóng bài vi phạm
                        </x-bladewind::button>
                    @else
                        <x-bladewind::button color="green" size="tiny" onclick="openReasonModal({ action: '{{ route('admin.adoptions.posts.status', $post) }}', status: 'available', title: 'Mở lại bài đăng #{{ $post->id }}', desc: 'Nhập lý do khôi phục bài đăng nhận nuôi' })">
                            Mở lại
                        </x-bladewind::button>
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
        <strong>Nguyên tắc vận hành:</strong> Người đăng bài cho nhận nuôi là người trực tiếp duyệt hoặc từ chối yêu cầu. Quản trị viên chỉ theo dõi và can thiệp ngoại lệ khi có tranh chấp, lừa đảo hoặc vi phạm.
    </div>
    <div class="space-y-3">
        @php $reqLabels = ['pending' => 'Chờ chủ bài duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy']; @endphp
        @forelse($adoptionRequests as $req)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-mono text-xs text-muted">#{{ $req->id }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $req->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($req->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-600') }}">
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
                    @if($req->admin_note)
                        <div class="mt-2 text-xs text-stone-600 bg-canvas px-3 py-1.5 rounded-lg border border-line">
                            <strong>Ghi chú:</strong> {{ $req->admin_note }}
                        </div>
                    @endif
                </div>
                <form action="{{ route('admin.adoptions.requests.intervene', $req) }}" method="POST" class="flex flex-col gap-2 shrink-0 w-full lg:w-72">
                    @csrf @method('PATCH')
                    <input type="text" name="admin_note" required placeholder="Lý do can thiệp ngoại lệ..."
                           class="px-3 py-1.5 rounded-xl border border-line bg-canvas/50 text-xs">
                    <div class="flex items-center gap-2">
                        <select name="status" class="flex-1 px-3 py-1.5 rounded-xl border border-line bg-canvas text-xs font-semibold">
                            @foreach($reqLabels as $st => $label)
                                @if($req->status === 'approved' && $st === 'rejected')
                                    @continue
                                @endif
                                <option value="{{ $st }}" @selected($req->status === $st)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-ink text-white text-xs font-semibold hover:bg-stone-800">Can thiệp</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có yêu cầu nhận nuôi nào.</div>
        @endforelse
        <div class="bg-surface border border-line rounded-2xl overflow-hidden">
            @include('admin.partials.pagination', ['paginator' => $adoptionRequests])
        </div>
    </div>
@endif
@endsection
