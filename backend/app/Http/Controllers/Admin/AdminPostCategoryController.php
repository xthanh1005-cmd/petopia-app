<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPostCategoryController extends Controller
{
    public function index(): View
    {
        $categories = PostCategory::withCount('posts')->orderBy('id')->get();

        return view('admin.post_categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $slug = Str::slug($data['name']);
        if (PostCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $cat = PostCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
        ]);

        AdminActivityLog::record('Tạo danh mục bài viết', 'post_category', $cat->id, null, ['name' => $cat->name]);

        return back()->with('success', "Đã tạo danh mục bài viết \"{$cat->name}\".");
    }

    public function update(Request $request, PostCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category->update($data);

        AdminActivityLog::record('Cập nhật danh mục bài viết', 'post_category', $category->id, null, $data);

        return back()->with('success', "Đã cập nhật danh mục \"{$category->name}\".");
    }
}
