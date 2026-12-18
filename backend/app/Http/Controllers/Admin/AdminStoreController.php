<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PetStore;
use App\Models\PetStoreCategory;
use App\Models\PetStoreImage;
use App\Models\PetStoreService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminStoreController extends Controller
{
    private function saveUploadedImages(Request $request, PetStore $store, ?string $primaryChoice = null): void
    {
        $newImages = [];
        if ($request->hasFile('image_files')) {
            $dir = public_path('uploads/stores');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $nextOrder = (int) $store->images()->max('sort_order') + 1;
            foreach ($request->file('image_files') as $index => $file) {
                if ($file && $file->isValid()) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $filename);
                    $newImages[$index] = $store->images()->create([
                        'image_url' => asset('uploads/stores/' . $filename),
                        'sort_order' => $nextOrder++,
                    ]);
                }
            }
        }

        $primaryId = null;
        if ($primaryChoice) {
            if (str_starts_with($primaryChoice, 'existing:')) {
                $primaryId = (int) substr($primaryChoice, 9);
            } elseif (str_starts_with($primaryChoice, 'new:')) {
                $idx = (int) substr($primaryChoice, 4);
                $primaryId = $newImages[$idx]->id ?? null;
            }
        }

        $allImages = $store->images()->get();
        if ($allImages->isEmpty()) {
            return;
        }

        $order = 1;
        foreach ($allImages as $img) {
            if ($primaryId && $img->id === $primaryId) {
                $img->update(['sort_order' => 0]);
            } else {
                $img->update(['sort_order' => $order++]);
            }
        }
    }

    public function index(Request $request): View
    {
        $isTrash = $request->boolean('trash');
        $query = ($isTrash ? PetStore::onlyTrashed() : PetStore::query())->with(['owner', 'category', 'approver', 'services', 'images'])
            ->withCount(['services', 'reviews'])
            ->withAvg('reviews', 'rating');

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->get('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $stores = $query->latest()->paginate(10)->withQueryString();
        $categories = PetStoreCategory::orderBy('id')->get();

        return view('admin.stores.index', compact('stores', 'categories', 'isTrash'));
    }

    public function trash(Request $request): View
    {
        $request->merge(['trash' => '1']);
        return $this->index($request);
    }

    public function restore(int $id): RedirectResponse
    {
        PetStore::onlyTrashed()->findOrFail($id)->restore();
        AdminActivityLog::record('Khôi phục cửa hàng', 'pet_store', $id, 'Khôi phục từ thùng rác');
        return redirect()->route('admin.stores.trash')->with('success', "Đã khôi phục cửa hàng #{$id}.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        PetStore::onlyTrashed()->findOrFail($id)->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn cửa hàng', 'pet_store', $id, 'Xóa khỏi thùng rác');
        return redirect()->route('admin.stores.trash')->with('success', "Đã xóa vĩnh viễn cửa hàng #{$id}.");
    }

    public function create(): View
    {
        $categories = PetStoreCategory::orderBy('id')->get();
        $owners = User::orderBy('full_name')->get(['id', 'full_name', 'email']);

        return view('admin.stores.form', [
            'store' => null,
            'categories' => $categories,
            'owners' => $owners,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'owner_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:pet_store_categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:191'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'province_code' => ['nullable', 'string', 'max:50'],
            'district_code' => ['nullable', 'string', 'max:50'],
            'ward_code' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:pending,approved,rejected,hidden'],
            'primary_image' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $store = PetStore::create([
            'owner_id' => $data['owner_id'],
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'address' => $data['address'],
            'opening_hours' => $data['opening_hours'] ?? null,
            'description' => $data['description'] ?? null,
            'province_code' => ($data['province_code'] ?? null) ?: '00',
            'district_code' => ($data['district_code'] ?? null) ?: '00',
            'ward_code' => ($data['ward_code'] ?? null) ?: '00',
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'status' => $data['status'],
            'approved_by' => $data['status'] === 'approved' ? $request->user()->id : null,
            'approved_at' => $data['status'] === 'approved' ? now() : null,
        ]);

        $this->saveUploadedImages($request, $store, $request->input('primary_image'));

        AdminActivityLog::record(
            'Thêm cửa hàng mới',
            'pet_store',
            $store->id,
            'Quản trị viên tạo cửa hàng mới'
        );

        return redirect()->route('admin.stores.show', $store)
            ->with('success', "Đã thêm cửa hàng {$store->name}.");
    }

    public function show(PetStore $store): View
    {
        $store->load(['owner', 'category', 'approver', 'images', 'services', 'reviews.user'])
            ->loadCount(['services', 'reviews'])
            ->loadAvg('reviews', 'rating');

        return view('admin.stores.show', compact('store'));
    }

    public function edit(PetStore $store): View
    {
        $store->load('images');
        $categories = PetStoreCategory::orderBy('id')->get();
        $owners = User::orderBy('full_name')->get(['id', 'full_name', 'email']);

        return view('admin.stores.form', compact('store', 'categories', 'owners'));
    }

    public function update(Request $request, PetStore $store): RedirectResponse
    {
        $data = $request->validate([
            'owner_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:pet_store_categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:191'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'province_code' => ['nullable', 'string', 'max:50'],
            'district_code' => ['nullable', 'string', 'max:50'],
            'ward_code' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:pending,approved,rejected,hidden'],
            'keep_image_ids' => ['nullable', 'array'],
            'primary_image' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $payload = [
            'owner_id' => $data['owner_id'],
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'address' => $data['address'],
            'opening_hours' => $data['opening_hours'] ?? null,
            'description' => $data['description'] ?? null,
            'province_code' => ($data['province_code'] ?? null) ?: ($store->province_code ?: '00'),
            'district_code' => ($data['district_code'] ?? null) ?: ($store->district_code ?: '00'),
            'ward_code' => ($data['ward_code'] ?? null) ?: ($store->ward_code ?: '00'),
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'status' => $data['status'],
        ];

        if ($data['status'] === 'approved' && $store->status !== 'approved') {
            $payload['approved_by'] = $request->user()->id;
            $payload['approved_at'] = now();
        }

        $store->update($payload);

        $keepIds = collect($request->input('keep_image_ids', []))->map(fn ($id) => (int) $id)->all();
        $store->images()->whereNotIn('id', $keepIds)->delete();
        $this->saveUploadedImages($request, $store, $request->input('primary_image'));

        AdminActivityLog::record(
            'Chỉnh sửa thông tin cửa hàng',
            'pet_store',
            $store->id,
            'Quản trị viên cập nhật thông tin cửa hàng'
        );

        return redirect()->route('admin.stores.show', $store)
            ->with('success', "Đã cập nhật cửa hàng {$store->name}.");
    }

    public function destroy(PetStore $store): RedirectResponse
    {
        $storeId = $store->id;
        $storeName = $store->name;
        $store->delete();

        AdminActivityLog::record(
            'Xóa cửa hàng',
            'pet_store',
            $storeId,
            "Quản trị viên xóa cửa hàng {$storeName}"
        );

        return redirect()->route('admin.stores.index')
            ->with('success', "Đã xóa cửa hàng {$storeName}.");
    }

    public function setPrimaryImage(PetStore $store, PetStoreImage $image): RedirectResponse
    {
        if ($image->pet_store_id !== $store->id) {
            abort(404);
        }

        $order = 1;
        foreach ($store->images()->get() as $item) {
            if ($item->id === $image->id) {
                $item->update(['sort_order' => 0]);
            } else {
                $item->update(['sort_order' => $order++]);
            }
        }

        return back()->with('success', 'Đã đặt ảnh làm ảnh chính của cửa hàng.');
    }

    public function updateStatus(Request $request, PetStore $store): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,hidden'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if ($store->status === 'approved' && $data['status'] === 'rejected') {
            return back()->with('error', 'Cửa hàng đã được duyệt không thể chuyển sang Từ chối. Vui lòng dùng Tạm ẩn nếu phát sinh vi phạm.');
        }

        if (in_array($data['status'], ['rejected', 'hidden'], true) && empty(trim((string) ($data['reason'] ?? '')))) {
            return back()->with('error', 'Vui lòng nhập lý do khi từ chối hoặc tạm ẩn cửa hàng.');
        }

        $old = $store->status;
        $payload = ['status' => $data['status']];
        if ($data['status'] === 'approved') {
            $payload['approved_by'] = $request->user()->id;
            $payload['approved_at'] = now();
        }

        $store->update($payload);

        AdminActivityLog::record(
            $data['status'] === 'approved' ? 'Duyệt cửa hàng' : 'Cập nhật trạng thái cửa hàng',
            'pet_store',
            $store->id,
            $data['reason'] ?? null,
            ['from' => $old, 'to' => $data['status']]
        );

        return back()->with('success', "Đã cập nhật trạng thái cửa hàng {$store->name}.");
    }

    public function storeService(Request $request, PetStore $store): RedirectResponse
    {
        $data = $request->validate([
            'service_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price_from' => ['required', 'numeric', 'min:0'],
            'price_to' => ['required', 'numeric', 'min:0', 'gte:price_from'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $service = $store->services()->create($data);

        AdminActivityLog::record(
            'Thêm dịch vụ cửa hàng',
            'pet_store_service',
            $service->id,
            "Thêm dịch vụ {$service->service_name} cho cửa hàng {$store->name}"
        );

        return back()->with('success', "Đã thêm dịch vụ {$service->service_name}.");
    }

    public function updateService(Request $request, PetStore $store, PetStoreService $service): RedirectResponse
    {
        if ($service->pet_store_id !== $store->id) {
            abort(404);
        }

        $data = $request->validate([
            'service_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price_from' => ['required', 'numeric', 'min:0'],
            'price_to' => ['required', 'numeric', 'min:0', 'gte:price_from'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $service->update($data);

        AdminActivityLog::record(
            'Chỉnh sửa dịch vụ cửa hàng',
            'pet_store_service',
            $service->id,
            "Cập nhật dịch vụ {$service->service_name} của cửa hàng {$store->name}"
        );

        return back()->with('success', "Đã cập nhật dịch vụ {$service->service_name}.");
    }

    public function destroyService(PetStore $store, PetStoreService $service): RedirectResponse
    {
        if ($service->pet_store_id !== $store->id) {
            abort(404);
        }

        $serviceId = $service->id;
        $serviceName = $service->service_name;
        $service->delete();

        AdminActivityLog::record(
            'Xóa dịch vụ cửa hàng',
            'pet_store_service',
            $serviceId,
            "Xóa dịch vụ {$serviceName} khỏi cửa hàng {$store->name}"
        );

        return back()->with('success', "Đã xóa dịch vụ {$serviceName}.");
    }

    public function serviceTrash(PetStore $store): View
    {
        $trashedServices = $store->services()->onlyTrashed()->latest()->paginate(10);
        return view('admin.stores.services_trash', compact('store', 'trashedServices'));
    }

    public function restoreService(PetStore $store, int $service): RedirectResponse
    {
        $item = $store->services()->onlyTrashed()->findOrFail($service);
        $item->restore();
        AdminActivityLog::record('Khôi phục dịch vụ cửa hàng', 'pet_store_service', $item->id, "Khôi phục dịch vụ cho {$store->name}");
        return redirect()->route('admin.stores.services.trash', $store)->with('success', "Đã khôi phục dịch vụ {$item->service_name}.");
    }

    public function forceDeleteService(PetStore $store, int $service): RedirectResponse
    {
        $item = $store->services()->onlyTrashed()->findOrFail($service);
        $serviceName = $item->service_name;
        $item->forceDelete();
        AdminActivityLog::record('Xóa vĩnh viễn dịch vụ cửa hàng', 'pet_store_service', $service, "Xóa dịch vụ {$serviceName} khỏi {$store->name}");
        return redirect()->route('admin.stores.services.trash', $store)->with('success', "Đã xóa vĩnh viễn dịch vụ {$serviceName}.");
    }
}
