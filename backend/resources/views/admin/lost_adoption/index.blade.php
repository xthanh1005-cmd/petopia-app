@extends('admin.layout')

@section('title', 'Thất lạc & Nhận nuôi — Quản trị Petopia')
@section('header', 'Thất lạc & Nhận nuôi thú cưng')
@section('subheader', 'Theo dõi tin báo thú cưng thất lạc và duyệt đơn nhận nuôi')

@section('content')
<!-- Tabs -->
<div class="flex flex-wrap items-center gap-2 mb-5">
    <a href="{{ route('admin.lost-adoption.index', ['tab' => 'lost']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'lost' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
        Tin báo thất lạc ({{ $lostReports->total() }})
    </a>
    <a href="{{ route('admin.lost-adoption.index', ['tab' => 'adoption']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'adoption' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
        Tin cho nhận nuôi ({{ $adoptionPosts->total() }})
    </a>
    <a href="{{ route('admin.lost-adoption.index', ['tab' => 'requests']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold border transition-colors {{ $tab === 'requests' ? 'bg-ink text-white border-ink' : 'bg-surface border-line text-stone-600 hover:text-ink' }}">
        Đơn xin nhận nuôi ({{ $adoptionRequests->total() }})
    </a>
</div>

@if($tab === 'lost')
    <div class="space-y-3">
        @forelse($lostReports as $report)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    @php
                        $lostLabels = ['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng'];
                    @endphp
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $report->status === 'lost' ? 'bg-rose-100 text-rose-700' : ($report->status === 'found' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600') }}">
                            {{ $lostLabels[$report->status] ?? $report->status }}
                        </span>
                        <span class="font-semibold text-sm text-ink">{{ $report->title }}</span>
                    </div>
                    <p class="text-xs text-stone-600">{{ $report->description }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>Loài: <strong>{{ $report->species }}</strong> ({{ $report->breed ?? '—' }})</span>
                        <span>Vị trí: {{ $report->last_seen_address }}</span>
                        <span class="font-mono">SĐT: {{ $report->contact_phone }}</span>
                        @if($report->reward > 0)
                            <span class="font-mono text-accent font-semibold">Hậu tạ: {{ number_format($report->reward) }}đ</span>
                        @endif
                    </div>
                </div>
                <form action="{{ route('admin.lost.status', $report) }}" method="POST" class="shrink-0">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-line bg-canvas text-xs font-semibold">
                        @foreach(['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng'] as $st => $label)
                            <option value="{{ $st }}" @selected($report->status === $st)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        @empty
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có tin báo thất lạc nào.</div>
        @endforelse
        @if($lostReports->hasPages())
            <div class="pt-2">{{ $lostReports->links() }}</div>
        @endif
    </div>
@elseif($tab === 'adoption')
    <div class="space-y-3">
        @forelse($adoptionPosts as $post)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    @php
                        $adoptPostLabels = ['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'];
                    @endphp
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->status === 'available' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $adoptPostLabels[$post->status] ?? $post->status }}
                        </span>
                        <span class="font-semibold text-sm text-ink">{{ $post->title }}</span>
                    </div>
                    <p class="text-xs text-stone-600">{{ $post->description }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>{{ $post->species }} · {{ $post->breed ?? '—' }} · {{ $post->age_description }}</span>
                        <span>Người đăng: {{ $post->user?->full_name }}</span>
                        <span class="font-mono">{{ $post->requests_count }} đơn xin nhận nuôi</span>
                    </div>
                </div>
                <form action="{{ route('admin.adoption-posts.status', $post) }}" method="POST" class="shrink-0">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-line bg-canvas text-xs font-semibold">
                        @foreach(['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'] as $st => $label)
                            <option value="{{ $st }}" @selected($post->status === $st)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        @empty
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có tin nhận nuôi nào.</div>
        @endforelse
        @if($adoptionPosts->hasPages())
            <div class="pt-2">{{ $adoptionPosts->links() }}</div>
        @endif
    </div>
@else
    <div class="space-y-3">
        @forelse($adoptionRequests as $req)
            <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-mono text-xs text-muted">#{{ $req->id }}</span>
                        <span class="font-semibold text-sm text-ink">{{ $req->requester?->full_name }}</span>
                        <span class="text-xs text-muted">xin nhận nuôi:</span>
                        <span class="text-xs font-semibold text-accent">{{ $req->adoptionPost?->title }}</span>
                    </div>
                    <p class="text-xs text-stone-700 mt-1">{{ $req->message }}</p>
                    <div class="text-xs text-muted mt-2 flex flex-wrap gap-x-4 gap-y-1">
                        <span>Chỗ ở: {{ $req->living_conditions ?? '—' }}</span>
                        <span>Kinh nghiệm: {{ $req->experience ?? '—' }}</span>
                        <span class="font-mono">SĐT: {{ $req->contact_phone }}</span>
                    </div>
                </div>
                <form action="{{ route('admin.adoption-requests.status', $req) }}" method="POST" class="flex items-center gap-2 shrink-0">
                    @csrf @method('PATCH')
                    <select name="status" class="px-3 py-1.5 rounded-xl border border-line bg-canvas text-xs font-semibold">
                        @foreach(['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'cancelled' => 'Đã hủy'] as $st => $label)
                            <option value="{{ $st }}" @selected($req->status === $st)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-ink text-white text-xs font-semibold hover:bg-stone-800">Lưu</button>
                </form>
            </div>
        @empty
            <div class="bg-surface border border-line rounded-2xl p-8 text-center text-sm text-muted">Không có đơn xin nhận nuôi nào.</div>
        @endforelse
        @if($adoptionRequests->hasPages())
            <div class="pt-2">{{ $adoptionRequests->links() }}</div>
        @endif
    </div>
@endif
@endsection
