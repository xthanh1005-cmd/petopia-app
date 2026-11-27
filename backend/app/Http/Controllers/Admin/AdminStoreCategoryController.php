<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PetStoreCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminStoreCategoryController extends Controller
{
    public function index(): View
    {
        $categories = PetStoreCategory::withCount('stores')->orderBy('id')->get();

        return view('admin.store_categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $slug = Str::slug($data['name']);
        if (PetStoreCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $cat = PetStoreCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ]);

        AdminActivityLog::record('Tạo danh mục cửa hàng', 'pet_store_category', $cat->id, null, ['name' => $cat->name]);

        return back()->with('success', "Đã tạo danh mục cửa hàng \"{$cat->name}\".");
    }

    public function update(Request $request, PetStoreCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category->update($data);

        AdminActivityLog::record('Cập nhật danh mục cửa hàng', 'pet_store_category', $category->id, null, $data);

        return back()->with('success', "Đã cập nhật danh mục \"{$category->name}\".");
    }
}
