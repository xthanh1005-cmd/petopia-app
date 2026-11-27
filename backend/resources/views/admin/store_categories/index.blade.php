@extends('admin.layout')

@section('title', 'Danh mục cửa hàng — Quản trị Petopia')
@section('header', 'Danh mục cửa hàng')
@section('subheader', 'Cấu hình loại hình cửa hàng/dịch vụ (chỉ Quản trị viên; không xóa cứng danh mục đang sử dụng)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-surface border border-line rounded-2xl p-5 h-fit">
        <h2 class="text-sm font-bold text-ink mb-4">Thêm loại hình cửa hàng</h2>
        <form action="{{ route('admin.store-categories.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Tên danh mục</label>
                <input type="text" name="name" required class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Mô tả</label>
                <textarea name="description" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Trạng thái</label>
                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    <option value="active">Hoạt động</option>
                    <option value="inactive">Ngừng sử dụng</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-white text-sm font-semibold">Tạo danh mục</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-surface border border-line rounded-2xl overflow-hidden">
        <div class="divide-y divide-line">
            @foreach($categories as $cat)
                <form action="{{ route('admin.store-categories.update', $cat) }}" method="POST" class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    @csrf @method('PATCH')
                    <div class="flex-1 space-y-2">
                        <div class="flex items-center gap-2">
                            <input type="text" name="name" value="{{ $cat->name }}" required class="px-3 py-1.5 rounded-lg border border-line bg-canvas/40 text-sm font-semibold text-ink w-full sm:w-64">
                            <span class="text-xs font-mono text-muted shrink-0">{{ $cat->stores_count }} cửa hàng</span>
                        </div>
                        <input type="text" name="description" value="{{ $cat->description }}" placeholder="Mô tả danh mục..." class="px-3 py-1.5 rounded-lg border border-line bg-canvas/40 text-xs text-stone-600 w-full">
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <select name="status" class="px-2.5 py-1.5 rounded-lg border border-line bg-canvas text-xs font-semibold">
                            <option value="active" @selected($cat->status === 'active')>Hoạt động</option>
                            <option value="inactive" @selected($cat->status === 'inactive')>Ngừng dùng</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-ink hover:bg-stone-800 text-white text-xs font-semibold">Lưu</button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
