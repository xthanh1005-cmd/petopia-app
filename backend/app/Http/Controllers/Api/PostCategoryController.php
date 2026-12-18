<?php

namespace App\Http\Controllers\Api;

use App\Models\PostCategory;
use Illuminate\Http\JsonResponse;

class PostCategoryController extends ApiController
{
    public function index(): JsonResponse
    {
        $categories = PostCategory::query()
            ->where('status', 'active')
            ->withCount(['posts' => fn ($q) => $q->where('status', 'active')->where('visibility', 'public')])
            ->orderBy('id')
            ->get();

        return $this->success($categories);
    }

    public function show(PostCategory $category): JsonResponse
    {
        $category->loadCount(['posts' => fn ($q) => $q->where('status', 'active')->where('visibility', 'public')]);

        return $this->success($category);
    }
}
