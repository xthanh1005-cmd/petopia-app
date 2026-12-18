<div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <div class="font-semibold text-rose-900">Thùng rác · {{ $trashItems->total() }} mục</div>
        <div class="text-xs text-rose-800 mt-1">Bạn có thể khôi phục mục đã xóa hoặc xóa vĩnh viễn.</div>
    </div>
    <a href="{{ $activeUrl }}" class="px-3.5 py-2 rounded-xl border border-rose-300 bg-white text-xs font-semibold text-rose-900 hover:bg-rose-100">← Danh sách đang hoạt động</a>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden">
    <div class="divide-y divide-line">
        @forelse($trashItems as $item)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="font-semibold text-ink">{{ $item->title ?? $item->name ?? $item->service_name ?? ($item->content ? \Illuminate\Support\Str::limit($item->content, 110) : ('#' . $item->id)) }}</div>
                    <div class="text-xs text-muted mt-1">Đã xóa lúc {{ $item->deleted_at?->format('d/m/Y H:i') }}</div>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <form action="{{ route($restoreRoute, $item->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Khôi phục</button>
                    </form>
                    <form action="{{ route($forceRoute, $item->id) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn mục này? Dữ liệu sẽ không thể khôi phục.');">
                        @csrf @method('DELETE')
                        <button class="px-3.5 py-2 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold">Xóa vĩnh viễn</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-muted">Thùng rác đang trống.</div>
        @endforelse
    </div>
    @include('admin.partials.pagination', ['paginator' => $trashItems])
</div>
