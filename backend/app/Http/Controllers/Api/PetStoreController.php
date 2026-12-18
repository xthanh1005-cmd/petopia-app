<?php

namespace App\Http\Controllers\Api;

use App\Models\PetStore;
use App\Models\PetStoreImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PetStoreController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = PetStore::query()
            ->where('status', 'approved')
            ->with([
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            ])
            ->withCount([
                'reviews' => fn ($q) => $q->where('status', 'active'),
                'services' => fn ($q) => $q->where('status', 'active'),
            ])
            ->withAvg(['reviews' => fn ($q) => $q->where('status', 'active')], 'rating');

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', (int) $categoryId);
        }

        if ($province = trim((string) $request->query('province_code', ''))) {
            $query->where('province_code', $province);
        }

        if ($district = trim((string) $request->query('district_code', ''))) {
            $query->where('district_code', $district);
        }

        if ($ward = trim((string) $request->query('ward_code', ''))) {
            $query->where('ward_code', $ward);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $latParam = $request->query('lat');
        $lngParam = $request->query('lng');
        $sort = trim((string) $request->query('sort', 'latest'));

        if (is_numeric($latParam) && is_numeric($lngParam)) {
            $lat = (float) $latParam;
            $lng = (float) $lngParam;
            $radiusKm = max(0.5, min(200.0, (float) $request->query('radius_km', 20)));

            $latDelta = $radiusKm / 111.045;
            $lngDelta = $radiusKm / (111.045 * max(0.01, abs(cos(deg2rad($lat)))));

            $candidates = $query
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereBetween('latitude', [$lat - $latDelta, $lat + $latDelta])
                ->whereBetween('longitude', [$lng - $lngDelta, $lng + $lngDelta])
                ->get()
                ->map(function (PetStore $store) use ($lat, $lng) {
                    $distance = $this->haversineKm($lat, $lng, (float) $store->latitude, (float) $store->longitude);
                    $store->setAttribute('distance_km', round($distance, 2));
                    return $store;
                })
                ->filter(fn (PetStore $s) => $s->getAttribute('distance_km') <= $radiusKm);

            $candidates = match ($sort) {
                'rating' => $candidates->sortByDesc(fn ($s) => (float) ($s->reviews_avg_rating ?? 0))->values(),
                default => $candidates->sortBy('distance_km')->values(),
            };

            $perPage = $this->perPage($request);
            $page = max(1, (int) $request->integer('page', 1));
            $paginator = new LengthAwarePaginator(
                $candidates->forPage($page, $perPage)->values(),
                $candidates->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return $this->paginated($paginator);
        }

        if ($sort === 'rating') {
            $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count');
        } else {
            $query->latest();
        }

        $stores = $query->paginate($this->perPage($request));

        return $this->paginated($stores);
    }

    public function show(Request $request, PetStore $store): JsonResponse
    {
        $viewer = $request->user('sanctum');

        if ($store->status !== 'approved' && (!$viewer || ($viewer->id !== $store->owner_id && !$this->isAdminOrMod($viewer)))) {
            return $this->error('Không tìm thấy cửa hàng.', 404);
        }

        $store->load([
            'owner:id,full_name,avatar,phone',
            'category:id,name,slug',
            'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            'services' => fn ($q) => $q->where('status', 'active')->orderBy('id'),
        ])->loadCount([
            'reviews' => fn ($q) => $q->where('status', 'active'),
            'services' => fn ($q) => $q->where('status', 'active'),
        ])->loadAvg(['reviews' => fn ($q) => $q->where('status', 'active')], 'rating');

        return $this->success($store);
    }

    public function myStores(Request $request): JsonResponse
    {
        $stores = $request->user()->petStores()
            ->with([
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            ])
            ->withCount([
                'reviews' => fn ($q) => $q->where('status', 'active'),
                'services',
            ])
            ->withAvg(['reviews' => fn ($q) => $q->where('status', 'active')], 'rating')
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($stores);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:pet_store_categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:191'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'province_code' => ['required', 'string', 'max:50'],
            'district_code' => ['required', 'string', 'max:50'],
            'ward_code' => ['required', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        $store = DB::transaction(function () use ($request, $validated) {
            $store = PetStore::create([
                'owner_id' => $request->user()->id,
                'category_id' => $validated['category_id'] ?? null,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'website' => $validated['website'] ?? null,
                'address' => $validated['address'],
                'province_code' => $validated['province_code'],
                'district_code' => $validated['district_code'],
                'ward_code' => $validated['ward_code'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'opening_hours' => $validated['opening_hours'] ?? null,
                'status' => 'pending',
            ]);

            if ($request->hasFile('image_files')) {
                foreach ($request->file('image_files') as $idx => $file) {
                    if ($file && $file->isValid()) {
                        $store->images()->create([
                            'image_url' => $this->storeUploadedFile($file, 'stores'),
                            'sort_order' => $idx + 1,
                        ]);
                    }
                }
            }

            return $store;
        });

        $store->load(['category:id,name,slug', 'images']);

        return $this->success($store, 'Đã gửi đăng ký cửa hàng, vui lòng chờ quản trị viên duyệt.', 201);
    }

    public function update(Request $request, PetStore $store): JsonResponse
    {
        if ($store->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa cửa hàng này.', 403);
        }

        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:pet_store_categories,id'],
            'name' => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:191'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'province_code' => ['sometimes', 'required', 'string', 'max:50'],
            'district_code' => ['sometimes', 'required', 'string', 'max:50'],
            'ward_code' => ['sometimes', 'required', 'string', 'max:50'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
        ]);

        $store->update($validated);
        $store->load(['category:id,name,slug', 'images']);

        return $this->success($store, 'Cập nhật thông tin cửa hàng thành công.');
    }

    public function destroy(Request $request, PetStore $store): JsonResponse
    {
        if ($store->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa cửa hàng này.', 403);
        }

        $store->delete();

        return $this->success(null, 'Đã xóa cửa hàng.');
    }

    public function storeImage(Request $request, PetStore $store): JsonResponse
    {
        if ($store->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền thêm ảnh cho cửa hàng này.', 403);
        }

        $validated = $request->validate([
            'image' => ['required_without:image_url', 'image', 'max:5120'],
            'image_url' => ['required_without:image', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imageUrl = $request->hasFile('image')
            ? $this->storeUploadedFile($request->file('image'), 'stores')
            : $validated['image_url'];

        $nextOrder = $validated['sort_order'] ?? ((int) $store->images()->max('sort_order') + 1);

        $image = $store->images()->create([
            'image_url' => $imageUrl,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $nextOrder,
        ]);

        return $this->success($image, 'Đã thêm ảnh cửa hàng.', 201);
    }

    public function destroyImage(Request $request, PetStore $store, PetStoreImage $image): JsonResponse
    {
        if ($image->pet_store_id !== $store->id) {
            return $this->error('Ảnh không thuộc cửa hàng này.', 404);
        }

        if ($store->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa ảnh cửa hàng này.', 403);
        }

        $image->delete();

        return $this->success(null, 'Đã xóa ảnh cửa hàng.');
    }
}
