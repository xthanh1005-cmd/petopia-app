@extends('admin.layout')

@section('title', ($report ? 'Chỉnh sửa tin thất lạc #' . $report->id : 'Đăng tin thú cưng thất lạc') . ' — Quản trị Petopia')
@section('header', $report ? 'Chỉnh sửa tin thú cưng thất lạc #' . $report->id : 'Đăng tin thú cưng thất lạc mới')
@section('subheader', 'Chỉ tin báo do quản trị viên tạo mới có thể chỉnh sửa tại đây')

@section('content')
<div class="mb-4">
    <a href="{{ $report ? route('admin.lost-pets.show', $report) : route('admin.lost-pets.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại</x-bladewind::button>
    </a>
</div>

<div class="bg-surface border border-line rounded-2xl p-6 max-w-3xl">
    <form method="POST"
          action="{{ $report ? route('admin.lost-pets.update', $report) : route('admin.lost-pets.store') }}"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @if($report)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tiêu đề tin báo <span class="text-rose-600">*</span></label>
            <input type="text" name="title" value="{{ old('title', $report?->title) }}" required
                   placeholder="VD: Tìm chó Poodle lông nâu lạc tại Quận 1"
                   class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Loài <span class="text-rose-600">*</span></label>
                <input type="text" name="species" value="{{ old('species', $report?->species) }}" required
                       placeholder="VD: Chó, Mèo..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Giống</label>
                <input type="text" name="breed" value="{{ old('breed', $report?->breed) }}"
                       placeholder="VD: Poodle, Corgi..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Địa điểm nhìn thấy lần cuối <span class="text-rose-600">*</span></label>
            <input type="text" name="last_seen_address" value="{{ old('last_seen_address', $report?->last_seen_address) }}" required
                   placeholder="Số nhà, đường, phường/xã, quận/huyện..."
                   class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
        </div>

        @php
            $initialRewardType = old('reward_type');
            if (!$initialRewardType) {
                if ($report && is_null($report->reward)) {
                    $initialRewardType = 'negotiable';
                } elseif ($report && (float) $report->reward > 0) {
                    $initialRewardType = 'amount';
                } else {
                    $initialRewardType = 'none';
                }
            }
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Thời điểm thất lạc <span class="text-rose-600">*</span></label>
                <input type="datetime-local" name="lost_date"
                       value="{{ old('lost_date', $report?->lost_date ? \Illuminate\Support\Carbon::parse($report->lost_date)->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                       required
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">SĐT liên hệ <span class="text-rose-600">*</span></label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $report?->contact_phone) }}" required
                       placeholder="09xxxxxxxx"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tiền hậu tạ</label>
                <select id="lost-reward-type" name="reward_type" onchange="toggleRewardAmount(this.value)"
                        class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    <option value="none" @selected($initialRewardType === 'none')>Không có</option>
                    <option value="negotiable" @selected($initialRewardType === 'negotiable')>Giá cả thương lượng</option>
                    <option value="amount" @selected($initialRewardType === 'amount')>Nhập số tiền cụ thể (VNĐ)</option>
                </select>
            </div>
            <div id="lost-reward-amount-wrap" class="{{ $initialRewardType === 'amount' ? '' : 'hidden' }}">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Số tiền hậu tạ (VNĐ)</label>
                <input type="number" min="0" step="1000" id="lost-reward-input" name="reward"
                       value="{{ old('reward', ($report && $report->reward > 0) ? (int) $report->reward : '') }}"
                       placeholder="VD: 500000"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        @if($report)
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Trạng thái <span class="text-rose-600">*</span></label>
                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    @foreach(['lost' => 'Đang tìm', 'found' => 'Đã tìm thấy', 'closed' => 'Đã đóng'] as $st => $label)
                        <option value="{{ $st }}" @selected(old('status', $report->status) === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Đặc điểm nhận dạng chi tiết <span class="text-rose-600">*</span></label>
            <textarea name="description" rows="4" required
                      class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">{{ old('description', $report?->description) }}</textarea>
        </div>

        @if($report && !empty($report->images))
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Hình ảnh hiện tại (bỏ chọn để xóa)</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($report->images as $imgUrl)
                        <label class="relative block cursor-pointer border border-slate-200 rounded-xl overflow-hidden">
                            <input type="checkbox" name="existing_images[]" value="{{ $imgUrl }}" checked class="absolute top-2 left-2 z-10 w-4 h-4">
                            <img src="{{ $imgUrl }}" alt="Ảnh nhận dạng" class="w-full h-24 object-cover">
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tải thêm hình ảnh</label>
            <input type="file" id="lost-image-files" name="image_files[]" multiple accept="image/*"
                   onchange="previewSelectedImages(this, 'lost-image-preview')"
                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
            <div id="lost-image-preview" class="hidden grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3"></div>
        </div>

        <script>
            function toggleRewardAmount(type) {
                const wrap = document.getElementById('lost-reward-amount-wrap');
                const input = document.getElementById('lost-reward-input');
                if (type === 'amount') {
                    wrap.classList.remove('hidden');
                } else {
                    wrap.classList.add('hidden');
                    input.value = '';
                }
            }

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
            <a href="{{ $report ? route('admin.lost-pets.show', $report) : route('admin.lost-pets.index') }}">
                <x-bladewind::button type="secondary" size="small">Hủy</x-bladewind::button>
            </a>
            <x-bladewind::button can_submit="true" color="blue" size="small">
                {{ $report ? 'Lưu thay đổi' : 'Đăng tin thất lạc' }}
            </x-bladewind::button>
        </div>
    </form>
</div>
@endsection
