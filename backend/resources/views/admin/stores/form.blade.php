@extends('admin.layout')

@section('title', ($store ? 'Chỉnh sửa cửa hàng #' . $store->id : 'Thêm cửa hàng mới') . ' — Quản trị Petopia')
@section('header', $store ? 'Chỉnh sửa cửa hàng: ' . $store->name : 'Thêm cửa hàng & Spa mới')
@section('subheader', 'Quản lý thông tin cửa hàng, danh mục, chủ sở hữu và hình ảnh')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<style>
    #store-location-map { height: 360px; min-height: 280px; z-index: 0; }
    .store-map-results { max-width: 100%; }
</style>
<div class="mb-4">
    <a href="{{ $store ? route('admin.stores.show', $store) : route('admin.stores.index') }}">
        <x-bladewind::button type="secondary" size="small">&larr; Quay lại</x-bladewind::button>
    </a>
</div>

<div class="bg-surface border border-line rounded-2xl p-6 max-w-3xl">
    <form method="POST"
          action="{{ $store ? route('admin.stores.update', $store) : route('admin.stores.store') }}"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @if($store)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tên cửa hàng <span class="text-rose-600">*</span></label>
                <input type="text" name="name" value="{{ old('name', $store?->name) }}" required
                       placeholder="VD: Happy Paws Grooming & Spa"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Danh mục</label>
                <select name="category_id" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('category_id', $store?->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Chủ sở hữu <span class="text-rose-600">*</span></label>
                <select name="owner_id" required class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" @selected((string) old('owner_id', $store?->owner_id ?? auth()->id()) === (string) $owner->id)>
                            {{ $owner->full_name }} ({{ $owner->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Trạng thái <span class="text-rose-600">*</span></label>
                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm">
                    @foreach(['approved' => 'Đã duyệt', 'pending' => 'Chờ duyệt', 'rejected' => 'Từ chối', 'hidden' => 'Đã ẩn'] as $st => $label)
                        <option value="{{ $st }}" @selected(old('status', $store?->status ?? 'approved') === $st)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Số điện thoại <span class="text-rose-600">*</span></label>
                <input type="text" name="phone" value="{{ old('phone', $store?->phone) }}" required
                       placeholder="09xxxxxxxx"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $store?->email) }}"
                       placeholder="store@petopia.vn"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Giờ mở cửa</label>
                <input type="text" name="opening_hours" value="{{ old('opening_hours', $store?->opening_hours) }}"
                       placeholder="08:00 - 21:00"
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Địa chỉ <span class="text-rose-600">*</span></label>
                <input type="text" id="store-address" name="address" value="{{ old('address', $store?->address) }}" required
                       placeholder="Số nhà, đường, phường/xã, quận/huyện..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Website / Fanpage</label>
                <input type="text" name="website" value="{{ old('website', $store?->website) }}"
                       placeholder="https://..."
                       class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        @php
            $savedLatitude = old('latitude', $store?->latitude);
            $savedLongitude = old('longitude', $store?->longitude);
            $hasSavedCoordinates = $savedLatitude !== null && $savedLongitude !== null && !((float) $savedLatitude === 0.0 && (float) $savedLongitude === 0.0);
        @endphp
        <section class="rounded-2xl border border-blue-200 bg-blue-50/50 p-4 sm:p-5 space-y-3" aria-labelledby="store-location-title">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="store-location-title" class="text-sm font-bold text-slate-900">Vị trí trên bản đồ</h2>
                    <p class="mt-1 text-xs text-slate-600">Tìm địa chỉ rồi chọn kết quả, nhập tọa độ hoặc bấm trực tiếp lên bản đồ để ghim cửa hàng.</p>
                </div>
                <button type="button" id="store-location-clear" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Xóa ghim</button>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <input type="search" id="store-location-search" value="{{ old('address', $store?->address) }}"
                       placeholder="Nhập địa chỉ cửa hàng để tìm trên bản đồ"
                       class="min-w-0 flex-1 rounded-xl border border-line bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <button type="button" id="store-location-search-button" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tìm địa chỉ</button>
            </div>
            <div id="store-location-results-wrap" class="hidden">
                <label for="store-location-results" class="mb-1 block text-xs font-semibold text-slate-700">Chọn kết quả phù hợp</label>
                <select id="store-location-results" class="store-map-results w-full rounded-xl border border-line bg-white px-3 py-2 text-sm"></select>
            </div>

            <div id="store-location-map" class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100" role="application" aria-label="Bản đồ chọn vị trí cửa hàng"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="store-latitude" class="mb-1 block text-xs font-semibold text-slate-700">Vĩ độ (latitude)</label>
                    <input type="number" id="store-latitude" name="latitude" value="{{ $hasSavedCoordinates ? $savedLatitude : '' }}" min="-90" max="90" step="any" inputmode="decimal"
                           placeholder="Ví dụ: 10.7769"
                           class="w-full rounded-xl border border-line bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label for="store-longitude" class="mb-1 block text-xs font-semibold text-slate-700">Kinh độ (longitude)</label>
                    <input type="number" id="store-longitude" name="longitude" value="{{ $hasSavedCoordinates ? $savedLongitude : '' }}" min="-180" max="180" step="any" inputmode="decimal"
                           placeholder="Ví dụ: 106.7009"
                           class="w-full rounded-xl border border-line bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>
            </div>
            <p id="store-location-status" class="min-h-5 text-xs text-slate-600" role="status" aria-live="polite">
                {{ $hasSavedCoordinates ? 'Đã có tọa độ. Có thể kéo ghim để chỉnh lại.' : 'Chưa chọn vị trí. Tọa độ có thể để trống nếu chưa xác định được.' }}
            </p>
            <p class="text-[11px] text-slate-500">Bản đồ © OpenStreetMap contributors · <a class="underline" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">Bản quyền bản đồ</a>. Tìm địa chỉ chỉ chạy khi bấm nút.</p>
        </section>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mô tả dịch vụ & tiện ích</label>
            <textarea name="description" rows="4"
                      class="w-full px-3.5 py-2 rounded-xl border border-line bg-canvas/50 text-sm focus:outline-none focus:border-blue-500">{{ old('description', $store?->description) }}</textarea>
        </div>

        @if($store && $store->images->count() > 0)
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Hình ảnh hiện tại (bỏ chọn "Giữ lại" để xóa · chọn "Ảnh chính" để hiển thị đại diện)</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($store->images as $img)
                        <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                            <img src="{{ $img->image_url }}" alt="{{ $store->name }}" class="w-full h-24 object-cover">
                            <div class="p-2 space-y-1 text-[11px] text-slate-700">
                                <label class="flex items-center gap-1.5 cursor-pointer">
                                    <input type="checkbox" name="keep_image_ids[]" value="{{ $img->id }}" checked class="w-3.5 h-3.5">
                                    <span>Giữ lại</span>
                                </label>
                                <label class="flex items-center gap-1.5 cursor-pointer font-semibold text-blue-700">
                                    <input type="radio" name="primary_image" value="existing:{{ $img->id }}" @checked($loop->first) class="w-3.5 h-3.5">
                                    <span>Ảnh chính</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tải thêm nhiều hình ảnh cửa hàng (có thể chọn nhiều lần & chọn ảnh chính)</label>
            <input type="file" id="store-image-input" name="image_files[]" multiple accept="image/*"
                   onchange="addStoreImages(this)"
                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
            <div id="store-image-preview" class="hidden grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3"></div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <a href="{{ $store ? route('admin.stores.show', $store) : route('admin.stores.index') }}">
                <x-bladewind::button type="secondary" size="small">Hủy</x-bladewind::button>
            </a>
            <x-bladewind::button can_submit="true" color="blue" size="small">
                {{ $store ? 'Lưu thay đổi' : 'Thêm cửa hàng' }}
            </x-bladewind::button>
        </div>
    </form>
</div>

<script>
    const storeFilesBuffer = new DataTransfer();

    function addStoreImages(input) {
        Array.from(input.files || []).forEach((file) => {
            storeFilesBuffer.items.add(file);
        });
        input.files = storeFilesBuffer.files;
        renderStoreImagePreviews();
    }

    function removeNewStoreImage(index) {
        const nextBuffer = new DataTransfer();
        Array.from(storeFilesBuffer.files).forEach((file, i) => {
            if (i !== index) {
                nextBuffer.items.add(file);
            }
        });
        storeFilesBuffer.items.clear();
        Array.from(nextBuffer.files).forEach((file) => storeFilesBuffer.items.add(file));
        document.getElementById('store-image-input').files = storeFilesBuffer.files;
        renderStoreImagePreviews();
    }

    function renderStoreImagePreviews() {
        const container = document.getElementById('store-image-preview');
        container.innerHTML = '';
        const files = Array.from(storeFilesBuffer.files);
        if (files.length === 0) {
            container.classList.add('hidden');
            return;
        }
        container.classList.remove('hidden');
        const hasCheckedPrimary = document.querySelector('input[name="primary_image"]:checked') !== null;

        files.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            const wrap = document.createElement('div');
            wrap.className = 'relative border border-slate-200 rounded-xl overflow-hidden bg-slate-50';
            wrap.innerHTML = `
                <button type="button" onclick="removeNewStoreImage(${index})"
                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-slate-900/75 text-white text-xs font-bold flex items-center justify-center hover:bg-rose-600">&times;</button>
                <img src="${url}" alt="${file.name}" class="w-full h-24 object-cover">
                <div class="p-2 text-[11px] font-semibold text-blue-700">
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" name="primary_image" value="new:${index}" ${!hasCheckedPrimary && index === 0 ? 'checked' : ''} class="w-3.5 h-3.5">
                        <span>Ảnh chính</span>
                    </label>
                </div>
            `;
            container.appendChild(wrap);
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (() => {
        const mapElement = document.getElementById('store-location-map');
        if (!mapElement || !window.L) return;

        const latitudeInput = document.getElementById('store-latitude');
        const longitudeInput = document.getElementById('store-longitude');
        const addressInput = document.getElementById('store-address');
        const searchInput = document.getElementById('store-location-search');
        const searchButton = document.getElementById('store-location-search-button');
        const status = document.getElementById('store-location-status');
        const resultsWrap = document.getElementById('store-location-results-wrap');
        const resultsSelect = document.getElementById('store-location-results');
        const defaultCenter = [10.8231, 106.6297];
        const initialLatitude = Number(latitudeInput.value);
        const initialLongitude = Number(longitudeInput.value);
        const hasInitialPoint = latitudeInput.value !== '' && longitudeInput.value !== '' && !(initialLatitude === 0 && initialLongitude === 0);
        const map = L.map(mapElement).setView(hasInitialPoint ? [initialLatitude, initialLongitude] : defaultCenter, hasInitialPoint ? 16 : 11);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>'
        }).addTo(map);

        let marker = null;
        let geocodeResults = [];
        let lastSearchAt = 0;

        function setStatus(message, isError = false) {
            status.textContent = message;
            status.classList.toggle('text-rose-700', isError);
            status.classList.toggle('text-slate-600', !isError);
        }

        function setPoint(latitude, longitude, zoom = 16) {
            const lat = Number(latitude);
            const lng = Number(longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) {
                setStatus('Tọa độ không hợp lệ. Vĩ độ phải từ -90 đến 90; kinh độ từ -180 đến 180.', true);
                return false;
            }

            latitudeInput.value = lat.toFixed(8).replace(/0+$/, '').replace(/\.$/, '');
            longitudeInput.value = lng.toFixed(8).replace(/0+$/, '').replace(/\.$/, '');
            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', () => {
                    const point = marker.getLatLng();
                    setPoint(point.lat, point.lng, map.getZoom());
                });
            } else {
                marker.setLatLng([lat, lng]);
            }

            map.setView([lat, lng], Math.max(map.getZoom(), zoom));
            setStatus(`Đã ghim vị trí: ${latitudeInput.value}, ${longitudeInput.value}. Có thể kéo ghim để chỉnh lại.`);
            return true;
        }

        if (hasInitialPoint) setPoint(initialLatitude, initialLongitude, 16);

        map.on('click', (event) => setPoint(event.latlng.lat, event.latlng.lng, map.getZoom()));
        let coordinateUpdateTimer = null;
        [latitudeInput, longitudeInput].forEach((input) => input.addEventListener('input', () => {
            window.clearTimeout(coordinateUpdateTimer);
            coordinateUpdateTimer = window.setTimeout(() => {
                if (latitudeInput.value === '' && longitudeInput.value === '') {
                    if (marker) map.removeLayer(marker);
                    marker = null;
                    setStatus('Chưa chọn vị trí. Tọa độ có thể để trống nếu chưa xác định được.');
                    return;
                }
                if (latitudeInput.value !== '' && longitudeInput.value !== '') setPoint(latitudeInput.value, longitudeInput.value, 16);
            }, 250);
        }));

        document.getElementById('store-location-clear').addEventListener('click', () => {
            latitudeInput.value = '';
            longitudeInput.value = '';
            if (marker) map.removeLayer(marker);
            marker = null;
            map.setView(defaultCenter, 11);
            setStatus('Đã xóa ghim. Tọa độ sẽ được lưu trống.');
        });

        map.whenReady(() => map.invalidateSize());
        window.addEventListener('resize', () => map.invalidateSize());

        searchButton.addEventListener('click', async () => {
            const query = searchInput.value.trim();
            if (!query) {
                setStatus('Nhập địa chỉ rồi bấm Tìm địa chỉ.', true);
                searchInput.focus();
                return;
            }

            const waitMs = Math.max(0, 1100 - (Date.now() - lastSearchAt));
            searchButton.disabled = true;
            searchButton.textContent = 'Đang tìm…';
            setStatus('Đang tìm vị trí theo địa chỉ…');

            try {
                if (waitMs) await new Promise((resolve) => setTimeout(resolve, waitMs));
                lastSearchAt = Date.now();
                const url = new URL('https://nominatim.openstreetmap.org/search');
                url.searchParams.set('format', 'jsonv2');
                url.searchParams.set('limit', '5');
                url.searchParams.set('accept-language', 'vi');
                url.searchParams.set('q', query);
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Dịch vụ tìm địa chỉ đang tạm thời không khả dụng.');
                geocodeResults = await response.json();
                if (!geocodeResults.length) {
                    setStatus('Không tìm thấy địa chỉ này. Hãy thử ghi rõ phường, quận và tỉnh/thành phố hoặc nhập tọa độ.', true);
                    resultsWrap.classList.add('hidden');
                    return;
                }

                resultsSelect.replaceChildren();
                geocodeResults.forEach((result, index) => {
                    const option = document.createElement('option');
                    option.value = String(index);
                    option.textContent = result.display_name;
                    resultsSelect.appendChild(option);
                });
                resultsWrap.classList.toggle('hidden', geocodeResults.length < 2);
                const result = geocodeResults[0];
                setPoint(result.lat, result.lon, 16);
                setStatus(geocodeResults.length > 1 ? 'Đã ghim kết quả đầu tiên. Chọn kết quả khác nếu cần.' : `Đã tìm thấy: ${result.display_name}`);
            } catch (error) {
                setStatus(error.message || 'Không thể tìm địa chỉ lúc này. Bạn vẫn có thể bấm bản đồ hoặc nhập tọa độ.', true);
            } finally {
                searchButton.disabled = false;
                searchButton.textContent = 'Tìm địa chỉ';
            }
        });

        resultsSelect.addEventListener('change', () => {
            const result = geocodeResults[Number(resultsSelect.value)];
            if (result) {
                setPoint(result.lat, result.lon, 16);
                setStatus(`Đã chọn: ${result.display_name}`);
            }
        });
    })();
</script>
@endsection
