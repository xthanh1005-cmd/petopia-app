<?php

namespace App\Http\Controllers\Api;

use App\Models\AdoptionPost;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdoptionPostController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = AdoptionPost::query()
            ->with(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar'])
            ->withCount('requests');

        if ($species = trim((string) $request->query('species', ''))) {
            $query->where('species', $species);
        }

        if ($gender = trim((string) $request->query('gender', ''))) {
            $query->where('gender', $gender);
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        if ($userId = $request->query('user_id')) {
            $query->where('user_id', (int) $userId);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate($this->perPage($request));

        return $this->paginated($posts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pet_id' => ['nullable', 'integer', 'exists:pets,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'age_description' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'unknown'])],
            'health_status' => ['nullable', 'string'],
            'adoption_conditions' => ['nullable', 'string'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        if (!empty($validated['pet_id'])) {
            $ownsPet = Pet::where('id', $validated['pet_id'])
                ->where('user_id', $request->user()->id)
                ->exists();
            if (!$ownsPet) {
                return $this->error('Thú cưng không thuộc tài khoản của bạn.', 403);
            }
        }

        $images = $validated['images'] ?? [];
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                if ($file && $file->isValid()) {
                    $images[] = $this->storeUploadedFile($file, 'adoptions');
                }
            }
        }

        $post = AdoptionPost::create([
            'user_id' => $request->user()->id,
            'pet_id' => $validated['pet_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'images' => $images ?: null,
            'species' => $validated['species'],
            'breed' => $validated['breed'] ?? null,
            'age_description' => $validated['age_description'] ?? null,
            'gender' => $validated['gender'] ?? 'unknown',
            'health_status' => $validated['health_status'] ?? null,
            'adoption_conditions' => $validated['adoption_conditions'] ?? null,
            'contact_phone' => $validated['contact_phone'],
            'status' => 'available',
        ]);

        $post->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar'])
            ->loadCount('requests');

        return $this->success($post, 'Đã đăng tin cho nhận nuôi.', 201);
    }

    public function show(AdoptionPost $adoptionPost): JsonResponse
    {
        $adoptionPost->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar'])
            ->loadCount('requests');

        return $this->success($adoptionPost);
    }

    public function update(Request $request, AdoptionPost $adoptionPost): JsonResponse
    {
        if ($adoptionPost->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa tin nhận nuôi này.', 403);
        }

        $validated = $request->validate([
            'pet_id' => ['nullable', 'integer', 'exists:pets,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'species' => ['sometimes', 'required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'age_description' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'unknown'])],
            'health_status' => ['nullable', 'string'],
            'adoption_conditions' => ['nullable', 'string'],
            'contact_phone' => ['sometimes', 'required', 'string', 'max:20'],
            'status' => ['nullable', Rule::in(['available', 'pending', 'adopted', 'closed'])],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        $images = array_key_exists('images', $validated) ? ($validated['images'] ?? []) : ($adoptionPost->images ?? []);
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                if ($file && $file->isValid()) {
                    $images[] = $this->storeUploadedFile($file, 'adoptions');
                }
            }
        }

        unset($validated['image_files']);
        if (array_key_exists('images', $validated) || $request->hasFile('image_files')) {
            $validated['images'] = $images ?: null;
        }

        $adoptionPost->update($validated);
        $adoptionPost->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar'])
            ->loadCount('requests');

        return $this->success($adoptionPost, 'Cập nhật tin nhận nuôi thành công.');
    }

    public function updateStatus(Request $request, AdoptionPost $adoptionPost): JsonResponse
    {
        if ($adoptionPost->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền cập nhật trạng thái tin nhận nuôi này.', 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['available', 'pending', 'adopted', 'closed'])],
        ]);

        $adoptionPost->update(['status' => $validated['status']]);

        return $this->success($adoptionPost, 'Cập nhật trạng thái tin nhận nuôi thành công.');
    }

    public function destroy(Request $request, AdoptionPost $adoptionPost): JsonResponse
    {
        if ($adoptionPost->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa tin nhận nuôi này.', 403);
        }

        $adoptionPost->delete();

        return $this->success(null, 'Đã xóa tin nhận nuôi.');
    }
}
