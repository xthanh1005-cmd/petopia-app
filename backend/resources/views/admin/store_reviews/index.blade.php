@extends('admin.layout')

@section('title', 'Đánh giá cửa hàng — Quản trị Petopia')
@section('header', 'Đánh giá cửa hàng')
@section('subheader', $selectedStore ? 'Đang xem toàn bộ đánh giá của ' . $selectedStore->name : 'Chọn một cửa hàng để xem và kiểm duyệt tất cả đánh giá của cửa hàng đó')

@section('content')
@if($selectedStore)
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.store-reviews.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface border border-line text-xs font-semibold text-ink hover:bg-canvas">
            &larr; Quay lại danh sách cửa hàng
        </a>
        <div class="text-xs font-mono text-amber-600 font-bold">
            ★ {{ $selectedStore->reviews_avg_rating ? number_format($selectedStore->reviews_avg_rating, 1) : '—' }} ({{ $selectedStore->reviews_count }} đánh giá)
        </div>
    </div>
@endif

<div class="bg-surface border border-line rounded-2xl p-4 mb-5">
    <form method="GET" action="{{ route('admin.store-reviews.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="search" name="q" value="{{ request('q') }}" oninput="debouncedFilterSubmit(this.form)" placeholder="Tìm nội dung đánh giá..."
               class="flex-1 min-w-[180px] px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        <select name="pet_store_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả cửa hàng</option>
            @foreach($allStores as $st)
                <option value="{{ $st->id }}" @selected(request('pet_store_id') == $st->id)>{{ $st->name }}</option>
            @endforeach
        </select>
        <select name="rating" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả số sao</option>
            @for($r = 5; $r >= 1; $r--)
                <option value="{{ $r }}" @selected(request('rating') == $r)>{{ $r }} sao</option>
            @endfor
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            <option value="">Tất cả trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Hiển thị</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Đã ẩn</option>
        </select>
        @if(request()->hasAny(['q', 'pet_store_id', 'rating', 'status']) && (request('q') !== '' || request('pet_store_id') || request('rating') || request('status')))
            <a href="{{ route('admin.store-reviews.index') }}" class="px-3.5 py-2 rounded-xl border border-line text-xs font-semibold text-slate-600 hover:bg-slate-50 whitespace-nowrap">Xóa lọc</a>
        @endif
    </form>
</div>

@if($stores !== null)
    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-line bg-canvas/60 text-[11px] font-semibold uppercase tracking-wider text-muted">
                        <th class="py-3 px-4 whitespace-nowrap">Cửa hàng</th>
                        <th class="py-3 px-4 whitespace-nowrap">Danh mục / Chủ sở hữu</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Điểm trung bình</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Số đánh giá</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-sm">
                    @forelse($stores as $store)
                        <tr class="hover:bg-canvas/40">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-ink">{{ $store->name }}</div>
                                <div class="text-xs text-muted">{{ $store->address }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-xs font-medium text-accent">{{ $store->category?->name ?? '—' }}</div>
                                <div class="text-xs text-muted">{{ $store->owner?->full_name }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono font-bold text-amber-600">
                                ★ {{ $store->reviews_avg_rating ? number_format($store->reviews_avg_rating, 1) : '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono text-xs">
                                <span class="font-semibold text-ink">{{ $store->reviews_count }} đánh giá</span>
                                @if($store->hidden_reviews_count > 0)
                                    <div class="text-rose-600 text-[11px]">({{ $store->hidden_reviews_count }} đã ẩn)</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.store-reviews.index', ['pet_store_id' => $store->id]) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold whitespace-nowrap">
                                    Xem đánh giá ({{ $store->reviews_count }})
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-sm text-muted">Chưa có cửa hàng nào có đánh giá.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.partials.pagination', ['paginator' => $stores])
    </div>
@else
    <div class="bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="divide-y divide-line">
            @forelse($reviews as $review)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-canvas/30">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-mono text-xs text-amber-600 font-bold">{{ str_repeat('★', $review->rating) }} ({{ $review->rating }}/5)</span>
                            <span class="text-sm font-semibold text-ink">{{ $review->user?->full_name }}</span>
                            <span class="text-xs text-muted">đánh giá</span>
                            <span class="text-xs font-semibold text-accent">{{ $review->store?->name }}</span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $review->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $review->status === 'active' ? 'Hiển thị' : 'Đã ẩn' }}
                            </span>
                        </div>
                        <p class="text-sm text-stone-700">{{ $review->content }}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button"
                                onclick="openDetailModal('review-detail-{{ $review->id }}', 'Chi tiết đánh giá #{{ $review->id }}')"
                                class="px-3 py-1.5 rounded-lg border border-line hover:bg-canvas text-xs font-semibold">Xem chi tiết</button>
                        @if($review->status === 'active')
                            <button type="button"
                                    onclick="openReasonModal({ action: '{{ route('admin.store-reviews.status', $review) }}', status: 'hidden', title: 'Ẩn đánh giá #{{ $review->id }}', desc: 'Chỉ ẩn khi đánh giá vi phạm quy định (spam, xúc phạm, giả mạo)' })"
                                    class="px-3 py-1.5 rounded-lg border border-line hover:bg-canvas text-xs font-semibold">Ẩn đánh giá</button>
                        @else
                            <form action="{{ route('admin.store-reviews.status', $review) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Khôi phục</button>
                            </form>
                        @endif
                    </div>
                </div>
                <template id="review-detail-{{ $review->id }}">
                    <div class="space-y-3">
                        <div><span class="text-xs text-muted">Cửa hàng:</span> <div class="font-semibold">{{ $review->store?->name }}</div></div>
                        <div><span class="text-xs text-muted">Người đánh giá:</span> <div class="font-semibold">{{ $review->user?->full_name }} ({{ $review->user?->email }})</div></div>
                        <div><span class="text-xs text-muted">Số sao:</span> <div class="font-mono text-amber-600 font-bold">{{ $review->rating }}/5 sao</div></div>
                        <div><span class="text-xs text-muted">Nội dung:</span> <div class="mt-1 p-3 rounded-xl bg-canvas border border-line">{{ $review->content }}</div></div>
                        <div><span class="text-xs text-muted">Thời gian:</span> <div class="font-mono text-xs">{{ $review->created_at?->format('d/m/Y H:i:s') }}</div></div>
                    </div>
                </template>
            @empty
                <div class="p-8 text-center text-sm text-muted">Không có đánh giá nào phù hợp.</div>
            @endforelse
        </div>
        @include('admin.partials.pagination', ['paginator' => $reviews])
    </div>
@endif
@endsection
