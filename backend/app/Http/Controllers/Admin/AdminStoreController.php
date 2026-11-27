<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PetStore;
use App\Models\PetStoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStoreController extends Controller
{
    public function index(Request $request): View
    {
        $query = PetStore::with(['owner', 'category', 'approver', 'services', 'images'])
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

        return view('admin.stores.index', compact('stores', 'categories'));
    }

    public function show(PetStore $store): View
    {
        $store->load(['owner', 'category', 'approver', 'images', 'services', 'reviews.user'])
            ->loadCount(['services', 'reviews'])
            ->loadAvg('reviews', 'rating');

        return view('admin.stores.show', compact('store'));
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
}
