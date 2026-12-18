<?php

namespace App\Http\Controllers\Api;

use App\Models\PetStoreCategory;
use Illuminate\Http\JsonResponse;

class PetStoreCategoryController extends ApiController
{
    public function index(): JsonResponse
    {
        $categories = PetStoreCategory::query()
            ->where('status', 'active')
            ->withCount(['stores' => fn ($q) => $q->where('status', 'approved')])
            ->orderBy('id')
            ->get();

        return $this->success($categories);
    }

    public function show(PetStoreCategory $category): JsonResponse
    {
        $category->loadCount(['stores' => fn ($q) => $q->where('status', 'approved')]);

        return $this->success($category);
    }
}
