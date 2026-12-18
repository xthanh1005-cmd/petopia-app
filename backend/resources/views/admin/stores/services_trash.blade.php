@extends('admin.layout')

@section('title', 'Thùng rác dịch vụ — Quản trị Petopia')
@section('header', 'Thùng rác dịch vụ')
@section('subheader', $store->name)

@section('content')
<div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <div class="font-semibold text-rose-900">{{ $trashedServices->total() }} dịch vụ đã xóa</div>
        <div class="text-xs text-rose-800 mt-1">Có thể khôi phục hoặc xóa vĩnh viễn từng dịch vụ.</div>
    </div>
    <a href="{{ route('admin.stores.show', $store) }}" class="px-3.5 py-2 rounded-xl border border-rose-300 bg-white text-xs font-semibold text-rose-900 hover:bg-rose-100">← Quay lại cửa hàng</a>
</div>

<div class="bg-surface border border-line rounded-2xl overflow-hidden divide-y divide-line">
    @forelse($trashedServices as $service)
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="font-semibold text-ink">{{ $service->service_name }}</div>
                <div class="text-xs text-muted mt-1">Đã xóa lúc {{ $service->deleted_at?->format('d/m/Y H:i') }} · {{ number_format($service->price_from) }}đ – {{ number_format($service->price_to) }}đ</div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form action="{{ route('admin.stores.services.restore', [$store, $service->id]) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Khôi phục</button>
                </form>
                <form action="{{ route('admin.stores.services.force-delete', [$store, $service->id]) }}" method="POST" onsubmit="return confirm('Xóa vĩnh viễn dịch vụ này? Dữ liệu sẽ không thể khôi phục.');">
                    @csrf @method('DELETE')
                    <button class="px-3.5 py-2 rounded-xl border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold">Xóa vĩnh viễn</button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-8 text-center text-sm text-muted">Thùng rác dịch vụ đang trống.</div>
    @endforelse
    @include('admin.partials.pagination', ['paginator' => $trashedServices])
</div>
@endsection
