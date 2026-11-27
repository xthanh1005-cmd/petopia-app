@extends('admin.layout')

@section('title', 'Tổng quan — Quản trị Petopia')
@section('header', 'Tổng quan hệ thống')
@section('subheader', 'Số liệu vận hành và hàng đợi cần xử lý từ CSDL Petopia')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <a href="{{ route('admin.users.index') }}" class="bg-surface border border-line rounded-2xl p-5 hover:border-accent/50 transition-colors">
        <div class="flex items-center justify-between gap-2 text-xs font-medium text-muted mb-2">
            <span class="whitespace-nowrap">Người dùng</span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-mono whitespace-nowrap">{{ $stats['users_active'] }} hoạt động · {{ $stats['users_blocked'] }} khóa</span>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-ink">{{ $stats['users_total'] }}</div>
        <div class="text-xs text-muted mt-1">Tài khoản trong hệ thống</div>
    </a>

    <a href="{{ route('admin.pets.index') }}" class="bg-surface border border-line rounded-2xl p-5 hover:border-accent/50 transition-colors">
        <div class="flex items-center justify-between gap-2 text-xs font-medium text-muted mb-2">
            <span class="whitespace-nowrap">Hồ sơ thú cưng</span>
            <span class="font-mono text-stone-600 whitespace-nowrap">{{ $stats['pets_dogs'] }} Chó · {{ $stats['pets_cats'] }} Mèo</span>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-ink">{{ $stats['pets_total'] }}</div>
        <div class="text-xs text-muted mt-1">Thú cưng đã đăng ký</div>
    </a>

    <a href="{{ route('admin.stores.index') }}" class="bg-surface border border-line rounded-2xl p-5 hover:border-accent/50 transition-colors">
        <div class="flex items-center justify-between gap-2 text-xs font-medium text-muted mb-2">
            <span class="whitespace-nowrap">Cửa hàng & Spa</span>
            @if($stats['stores_pending'] > 0)
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-mono whitespace-nowrap">{{ $stats['stores_pending'] }} chờ duyệt</span>
            @else
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-mono whitespace-nowrap">Đã duyệt hết</span>
            @endif
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-ink">{{ $stats['stores_total'] }}</div>
        <div class="text-xs text-muted mt-1">{{ $stats['stores_approved'] }} cơ sở đã duyệt · {{ $stats['reviews_total'] }} đánh giá</div>
    </a>

    <a href="{{ route('admin.reports.index') }}" class="bg-surface border border-line rounded-2xl p-5 hover:border-accent/50 transition-colors">
        <div class="flex items-center justify-between text-xs font-medium text-muted mb-2">
            <span>Hàng đợi cần xử lý</span>
            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 font-mono">{{ $stats['reports_pending'] }} báo cáo</span>
        </div>
        <div class="text-3xl font-bold font-mono tabular-nums text-ink">{{ $stats['reports_pending'] + $stats['posts_pending'] + $stats['stores_pending'] }}</div>
        <div class="text-xs text-muted mt-1">{{ $stats['posts_pending'] }} bài chờ duyệt · {{ $stats['lost_active'] }} thú thất lạc</div>
    </a>
</div>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    <a href="{{ route('admin.posts.index') }}" class="bg-surface border border-line rounded-xl px-4 py-3 flex items-center justify-between hover:border-accent/50">
        <span class="text-xs text-muted">Bài viết / Bình luận</span>
        <span class="font-mono font-semibold text-sm">{{ $stats['posts_total'] }} / {{ $stats['comments_total'] }}</span>
    </a>
    <a href="{{ route('admin.lost-pets.index') }}" class="bg-surface border border-line rounded-xl px-4 py-3 flex items-center justify-between hover:border-accent/50">
        <span class="text-xs text-muted">Thất lạc (Tìm / Thấy)</span>
        <span class="font-mono font-semibold text-sm text-rose-600">{{ $stats['lost_active'] }} / {{ $stats['lost_found'] }}</span>
    </a>
    <a href="{{ route('admin.adoptions.index') }}" class="bg-surface border border-line rounded-xl px-4 py-3 flex items-center justify-between hover:border-accent/50">
        <span class="text-xs text-muted">Tin nhận nuôi mở</span>
        <span class="font-mono font-semibold text-sm text-emerald-700">{{ $stats['adoption_available'] }}</span>
    </a>
    <a href="{{ route('admin.adoptions.index', ['tab' => 'requests']) }}" class="bg-surface border border-line rounded-xl px-4 py-3 flex items-center justify-between hover:border-accent/50">
        <span class="text-xs text-muted">Yêu cầu nhận nuôi chờ</span>
        <span class="font-mono font-semibold text-sm text-amber-700">{{ $stats['adoption_requests_pending'] }}</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-ink">Cửa hàng chờ phê duyệt</h2>
                <p class="text-xs text-muted">Kiểm tra thông tin trước khi cho phép hiển thị</p>
            </div>
            <a href="{{ route('admin.stores.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-accent hover:underline">Xem chi tiết</a>
        </div>
        <div class="divide-y divide-line">
            @forelse($pendingStores as $store)
                <div class="p-4 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-ink truncate">{{ $store->name }}</div>
                        <div class="text-xs text-muted mt-0.5">{{ $store->category?->name ?? 'Chưa phân loại' }} · Chủ: {{ $store->owner?->full_name }}</div>
                        <div class="text-xs text-stone-500 mt-1 truncate">{{ $store->address }}</div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <form action="{{ route('admin.stores.status', $store) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Duyệt</button>
                        </form>
                        <button type="button"
                                onclick="openReasonModal({ action: '{{ route('admin.stores.status', $store) }}', status: 'rejected', title: 'Từ chối cửa hàng', desc: '{{ addslashes($store->name) }}' })"
                                class="px-2.5 py-1.5 rounded-lg border border-line hover:bg-rose-50 hover:text-rose-700 text-xs font-medium">Từ chối</button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted">Không có cửa hàng nào đang chờ duyệt.</div>
            @endforelse
        </div>
    </section>

    <section class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-ink">Báo cáo vi phạm chờ xử lý</h2>
                <p class="text-xs text-muted">Các phản ánh từ cộng đồng cần xác minh</p>
            </div>
            <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-accent hover:underline">Xem chi tiết</a>
        </div>
        <div class="divide-y divide-line">
            @php
                $targetLabels = [
                    'post' => 'Bài viết',
                    'comment' => 'Bình luận',
                    'pet_store' => 'Cửa hàng',
                    'user' => 'Người dùng',
                    'lost_pet_report' => 'Tin thất lạc',
                    'adoption_post' => 'Tin nhận nuôi',
                ];
            @endphp
            @forelse($pendingReports as $report)
                <div class="p-4 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md bg-canvas border border-line text-[11px] font-mono">{{ $targetLabels[$report->target_type] ?? $report->target_type }} #{{ $report->target_id }}</span>
                            <span class="text-sm font-semibold text-ink truncate">{{ $report->reason }}</span>
                        </div>
                        <p class="text-xs text-muted mt-1 line-clamp-2">{{ $report->description }}</p>
                        <div class="text-[11px] text-stone-400 mt-1">Người báo: {{ $report->reporter?->full_name }}</div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button"
                                onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'resolved', title: 'Xử lý báo cáo #{{ $report->id }}', desc: 'Ghi rõ kết quả xử lý (cảnh cáo, ẩn nội dung, khóa tài khoản...)' })"
                                class="px-2.5 py-1.5 rounded-lg bg-ink hover:bg-stone-800 text-white text-xs font-semibold">Xử lý</button>
                        <button type="button"
                                onclick="openReasonModal({ action: '{{ route('admin.reports.handle', $report) }}', status: 'rejected', title: 'Từ chối báo cáo #{{ $report->id }}', desc: 'Nhập lý do báo cáo không hợp lệ hoặc chưa đủ căn cứ' })"
                                class="px-2.5 py-1.5 rounded-lg border border-line hover:bg-canvas text-xs font-medium">Từ chối</button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted">Tất cả báo cáo đã được xử lý.</div>
            @endforelse
        </div>
    </section>

    <section class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-ink">Thú cưng đang thất lạc</h2>
                <p class="text-xs text-muted">Theo dõi tin báo cần xác minh</p>
            </div>
            <a href="{{ route('admin.lost-pets.index') }}" class="text-xs font-semibold text-accent hover:underline">Xem tất cả</a>
        </div>
        <div class="divide-y divide-line">
            @forelse($activeLostPets as $lost)
                <div class="p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-ink truncate">{{ $lost->title }}</div>
                        <div class="text-xs text-muted mt-0.5">{{ $lost->species }} · {{ $lost->breed ?? 'Không rõ giống' }} · SĐT: <span class="font-mono">{{ $lost->contact_phone }}</span></div>
                        <div class="text-xs text-stone-500 mt-0.5 truncate">{{ $lost->last_seen_address }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-semibold shrink-0">Đang tìm</span>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted">Không có tin thất lạc nào đang mở.</div>
            @endforelse
        </div>
    </section>

    <section class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-line">
            <h2 class="text-sm font-bold text-ink">Nhật ký hoạt động quản trị gần đây</h2>
            <p class="text-xs text-muted">Dấu vết các thao tác kiểm duyệt và xử lý</p>
        </div>
        <div class="divide-y divide-line">
            @forelse($recentLogs as $log)
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-ink">{{ $log->admin?->full_name ?? 'Hệ thống' }} — {{ $log->action }}</span>
                        <span class="text-[11px] font-mono text-muted">{{ $log->created_at?->format('d/m H:i') }}</span>
                    </div>
                    @if($log->reason)
                        <div class="text-xs text-stone-600 mt-1">Lý do: {{ $log->reason }}</div>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-xs text-muted">Chưa có thao tác quản trị nào được ghi nhận.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
