@if($paginator->total() > 0)
    <div class="px-4 py-3 border-t border-line bg-canvas/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-muted">
        <div>
            Hiển thị <span class="font-mono font-semibold text-ink">{{ $paginator->firstItem() }}</span>
            – <span class="font-mono font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            trên tổng <span class="font-mono font-semibold text-ink">{{ $paginator->total() }}</span> bản ghi
        </div>
        @if($paginator->hasPages())
            <div>{{ $paginator->links() }}</div>
        @else
            <div class="font-mono text-[11px] text-stone-400">Trang 1 / 1</div>
        @endif
    </div>
@endif
