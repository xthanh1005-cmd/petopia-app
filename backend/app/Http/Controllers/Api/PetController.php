<?php

namespace App\Http\Controllers\Api;

use App\Models\Pet;
use App\Models\PetImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetController extends ApiController
{
    private function applySpeciesFilter($query, mixed $rawSpecies): void
    {
        $species = trim((string) $rawSpecies);
        if ($species === '') {
            return;
        }

        $speciesList = array_values(array_filter(array_map('trim', explode(',', $species)), fn ($s) => $s !== ''));
        if (count($speciesList) === 1) {
            $query->where('species', $speciesList[0]);
        } elseif (count($speciesList) > 1) {
            $query->whereIn('species', $speciesList);
        }
    }

    public function publicIndex(Request $request): JsonResponse
    {
        $query = Pet::query()
            ->with([
                'user:id,full_name,avatar,phone',
                'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
            ]);

        $this->applySpeciesFilter($query, $request->query('species'));

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        if ($userId = $request->query('user_id')) {
            $query->where('user_id', (int) $userId);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%")
                    ->orWhere('color', 'like', "%{$search}%");
            });
        }

        if ($request->query('sort') === 'latest') {
            $query->latest('id');
        } else {
            $query->orderBy('id');
        }

        $pets = $query->paginate($this->perPage($request, 20, 50));

        return $this->paginated($pets);
    }

    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->pets()
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

        $this->applySpeciesFilter($query, $request->query('species'));

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('breed', 'like', "%{$search}%");
            });
        }

        $pets = $query->latest()->paginate($this->perPage($request));

        return $this->paginated($pets);
    }

    public function store(Request $request): JsonResponse
    {
        $avatarRules = $request->hasFile('avatar')
            ? ['nullable', 'image', 'max:5120']
            : ['nullable', 'string', 'max:255'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'unknown'])],
            'date_of_birth' => ['nullable', 'date'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'color' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'avatar' => $avatarRules,
            'status' => ['nullable', Rule::in(['active', 'lost', 'adopted', 'deceased'])],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->storeUploadedFile($request->file('avatar'), 'pets');
        }

        $pet = Pet::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'],
            'species' => $validated['species'],
            'breed' => $validated['breed'] ?? null,
            'gender' => $validated['gender'] ?? 'unknown',
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'height' => $validated['height'] ?? null,
            'color' => $validated['color'] ?? null,
            'description' => $validated['description'] ?? null,
            'avatar' => $validated['avatar'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $idx => $file) {
                if ($file && $file->isValid()) {
                    $pet->images()->create([
                        'image_url' => $this->storeUploadedFile($file, 'pets'),
                        'sort_order' => $idx + 1,
                    ]);
                }
            }
        }

        $pet->load('images');

        return $this->success($pet, 'Tạo hồ sơ thú cưng thành công.', 201);
    }

    public function show(Request $request, Pet $pet): JsonResponse
    {
        $pet->load([
            'user:id,full_name,avatar,phone',
            'images' => fn ($q) => $q->orderBy('sort_order')->orderBy('id'),
        ]);

        $viewer = $request->user('sanctum');
        if ($viewer && ($viewer->id === $pet->user_id || $this->isAdminOrMod($viewer))) {
            $pet->load([
                'healthRecords' => fn ($q) => $q->orderByDesc('record_date'),
                'reminders' => fn ($q) => $q->orderBy('reminder_date'),
            ]);
        }

        return $this->success($pet);
    }

    public function update(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa thú cưng này.', 403);
        }

        $avatarRules = $request->hasFile('avatar')
            ? ['nullable', 'image', 'max:5120']
            : ['nullable', 'string', 'max:255'];

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'species' => ['sometimes', 'required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'unknown'])],
            'date_of_birth' => ['nullable', 'date'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'color' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'avatar' => $avatarRules,
            'status' => ['nullable', Rule::in(['active', 'lost', 'adopted', 'deceased'])],
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->storeUploadedFile($request->file('avatar'), 'pets');
        }

        $pet->update($validated);
        $pet->load('images');

        return $this->success($pet, 'Cập nhật hồ sơ thú cưng thành công.');
    }

    public function destroy(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa thú cưng này.', 403);
        }

        $pet->delete();

        return $this->success(null, 'Đã xóa hồ sơ thú cưng.');
    }

    public function images(Pet $pet): JsonResponse
    {
        $images = $pet->images()->orderBy('sort_order')->orderBy('id')->get();

        return $this->success($images);
    }

    public function storeImage(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền thêm ảnh cho thú cưng này.', 403);
        }

        $validated = $request->validate([
            'image' => ['required_without:image_url', 'image', 'max:5120'],
            'image_url' => ['required_without:image', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imageUrl = $request->hasFile('image')
            ? $this->storeUploadedFile($request->file('image'), 'pets')
            : $validated['image_url'];

        $nextOrder = $validated['sort_order'] ?? ((int) $pet->images()->max('sort_order') + 1);

        $image = $pet->images()->create([
            'image_url' => $imageUrl,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $nextOrder,
        ]);

        return $this->success($image, 'Đã thêm ảnh thú cưng.', 201);
    }

    public function destroyImage(Request $request, Pet $pet, PetImage $image): JsonResponse
    {
        if ($image->pet_id !== $pet->id) {
            return $this->error('Ảnh không thuộc thú cưng này.', 404);
        }

        if ($pet->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa ảnh này.', 403);
        }

        $image->delete();

        return $this->success(null, 'Đã xóa ảnh thú cưng.');
    }
}
