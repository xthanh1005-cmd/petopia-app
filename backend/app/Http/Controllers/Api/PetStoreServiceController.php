<?php

namespace App\Http\Controllers\Api;

use App\Models\PetStore;
use App\Models\PetStoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetStoreServiceController extends ApiController
{
    public function index(Request $request, PetStore $store): JsonResponse
    {
        $viewer = $request->user('sanctum');
        $isOwnerOrAdmin = $viewer && ($viewer->id === $store->owner_id || $this->isAdminOrMod($viewer));

        if ($store->status !== 'approved' && !$isOwnerOrAdmin) {
            return $this->error('Không tìm thấy cửa hàng.', 404);
        }

        $query = $store->services()->orderBy('id');
        if (!$isOwnerOrAdmin) {
            $query->where('status', 'active');
        }

        return $this->success($query->get());
    }

    public function store(Request $request, PetStore $store): JsonResponse
    {
        if ($store->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền thêm dịch vụ cho cửa hàng này.', 403);
        }

        $validated = $request->validate([
            'service_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'gte:price_from'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $service = $store->services()->create([
            'service_name' => $validated['service_name'],
            'description' => $validated['description'] ?? null,
            'price_from' => $validated['price_from'] ?? 0,
            'price_to' => $validated['price_to'] ?? ($validated['price_from'] ?? 0),
            'status' => $validated['status'] ?? 'active',
        ]);

        return $this->success($service, 'Đã thêm dịch vụ cửa hàng.', 201);
    }

    public function update(Request $request, PetStoreService $service): JsonResponse
    {
        $service->load('store');

        if ($service->store?->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa dịch vụ này.', 403);
        }

        $validated = $request->validate([
            'service_name' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $priceFrom = $validated['price_from'] ?? $service->price_from;
        $priceTo = $validated['price_to'] ?? $service->price_to;
        if ((float) $priceTo < (float) $priceFrom) {
            return $this->error('Giá đến phải lớn hơn hoặc bằng giá từ.', 422);
        }

        $service->update($validated);

        return $this->success($service, 'Cập nhật dịch vụ thành công.');
    }

    public function destroy(Request $request, PetStoreService $service): JsonResponse
    {
        $service->load('store');

        if ($service->store?->owner_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa dịch vụ này.', 403);
        }

        $service->delete();

        return $this->success(null, 'Đã xóa dịch vụ.');
    }
}
