@extends('admin.layout')

@section('title', ($post ? 'Chỉnh sửa bài đăng nhận nuôi #' . $post->id : 'Đăng bài cho nhận nuôi') . ' — Quản trị Petopia')
@section('header', $post ? 'Chỉnh sửa bài đăng nhận nuôi #' . $post->id : 'Đăng bài cho nhận nuôi mới')
@section('subheader', 'Chỉ bài đăng do quản trị viên tạo mới có thể chỉnh sửa tại đây')

@section('content')
<div class="mb-4">
    <a href="{{ $post ? route('admin.adoptions.posts.show', $post) : route('admin.adoptions.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại</x-bladewind::button>
    </a>
</div>

<div class="bg-surface border border-line rounded-2xl p-6 max-w-3xl">
    <form method="POST"
          action="{{ $post ? route('admin.adoptions.posts.update', $post) : route('admin.adoptions.posts.store') }}"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @if($post)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tiêu đề bài đăng <span class="text-rose-600">*</span></label>
            <input type="text" name="title" value="{{ old('title', $post?->title) }}" required
                   placeholder="VD: Tìm chủ yêu thương cho bé mèo mướp 3 tháng tuổi"
                   class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Loài <span class="text-rose-600">*</span></label>
                <input type="text" name="species" value="{{ old('species', $post?->species) }}" required
                       placeholder="VD: Chó, Mèo..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Giống</label>
                <input type="text" name="breed" value="{{ old('breed', $post?->breed) }}"
                       placeholder="VD: Poodle, Mèo ta..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Độ tuổi</label>
                <input type="text" name="age_description" value="{{ old('age_description', $post?->age_description) }}"
                       placeholder="VD: 3 tháng tuổi"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Giới tính <span class="text-rose-600">*</span></label>
                <select name="gender" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    @foreach(['male' => 'Đực', 'female' => 'Cái', 'unknown' => 'Chưa rõ'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('gender', $post?->gender ?? 'unknown') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">SĐT liên hệ <span class="text-rose-600">*</span></label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $post?->contact_phone) }}" required
                       placeholder="09xxxxxxxx"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        @if($post)
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Trạng thái bài đăng <span class="text-rose-600">*</span></label>
                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    @foreach(['available' => 'Đang mở', 'pending' => 'Đang xử lý', 'adopted' => 'Đã nhận nuôi', 'closed' => 'Đã đóng'] as $st => $label)
                        <option value="{{ $st }}" @selected(old('status', $post->status) === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tình trạng sức khỏe</label>
            <textarea name="health_status" rows="2" placeholder="VD: Đã tiêm phòng, tẩy giun đầy đủ..."
                      class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">{{ old('health_status', $post?->health_status) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Điều kiện nhận nuôi</label>
            <textarea name="adoption_conditions" rows="2" placeholder="VD: Có lưới an toàn, cam kết gửi ảnh cập nhật..."
                      class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">{{ old('adoption_conditions', $post?->adoption_conditions) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mô tả hoàn cảnh & tính cách <span class="text-rose-600">*</span></label>
            <textarea name="description" rows="4" required
                      class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">{{ old('description', $post?->description) }}</textarea>
        </div>

        @if($post && !empty($post->images))
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Hình ảnh hiện tại (bỏ chọn để xóa)</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($post->images as $imgUrl)
                        <label class="relative block cursor-pointer border border-slate-200 rounded-xl overflow-hidden">
                            <input type="checkbox" name="existing_images[]" value="{{ $imgUrl }}" checked class="absolute top-2 left-2 z-10 w-4 h-4">
                            <img src="{{ $imgUrl }}" alt="Ảnh thú cưng" class="w-full h-24 object-cover">
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tải thêm hình ảnh</label>
            <input type="file" id="adoption-image-files" name="image_files[]" multiple accept="image/*"
                   onchange="previewSelectedImages(this, 'adoption-image-preview')"
                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
            <div id="adoption-image-preview" class="hidden grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3"></div>
        </div>

        <script>
            function previewSelectedImages(input, containerId) {
                const container = document.getElementById(containerId);
                container.innerHTML = '';
                const files = Array.from(input.files || []);
                if (files.length === 0) {
                    container.classList.add('hidden');
                    return;
                }
                container.classList.remove('hidden');
                files.forEach((file) => {
                    const url = URL.createObjectURL(file);
                    const wrap = document.createElement('div');
                    wrap.className = 'relative border border-slate-200 rounded-xl overflow-hidden bg-slate-50';
                    wrap.innerHTML = `<img src="${url}" alt="${file.name}" class="w-full h-24 object-cover">`;
                    container.appendChild(wrap);
                });
            }
        </script>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ $post ? route('admin.adoptions.posts.show', $post) : route('admin.adoptions.index') }}">
                <x-bladewind::button type="secondary" size="small">Hủy</x-bladewind::button>
            </a>
            <x-bladewind::button can_submit="true" color="blue" size="small">
                {{ $post ? 'Lưu thay đổi' : 'Đăng bài nhận nuôi' }}
            </x-bladewind::button>
        </div>
    </form>
</div>
@endsection
