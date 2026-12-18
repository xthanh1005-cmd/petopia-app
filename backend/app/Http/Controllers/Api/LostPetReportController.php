<?php

namespace App\Http\Controllers\Api;

use App\Models\LostPetReport;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class LostPetReportController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = LostPetReport::query()
            ->with(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar']);

        if ($species = trim((string) $request->query('species', ''))) {
            $query->where('species', $species);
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
                    ->orWhere('breed', 'like', "%{$search}%")
                    ->orWhere('last_seen_address', 'like', "%{$search}%");
            });
        }

        $latParam = $request->query('lat');
        $lngParam = $request->query('lng');

        if (is_numeric($latParam) && is_numeric($lngParam)) {
            $lat = (float) $latParam;
            $lng = (float) $lngParam;
            $radiusKm = max(0.5, min(200.0, (float) $request->query('radius_km', 15)));

            $latDelta = $radiusKm / 111.045;
            $lngDelta = $radiusKm / (111.045 * max(0.01, abs(cos(deg2rad($lat)))));

            $candidates = $query
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereBetween('latitude', [$lat - $latDelta, $lat + $latDelta])
                ->whereBetween('longitude', [$lng - $lngDelta, $lng + $lngDelta])
                ->get()
                ->map(function (LostPetReport $report) use ($lat, $lng) {
                    $distance = $this->haversineKm($lat, $lng, (float) $report->latitude, (float) $report->longitude);
                    $report->setAttribute('distance_km', round($distance, 2));
                    return $report;
                })
                ->filter(fn (LostPetReport $r) => $r->getAttribute('distance_km') <= $radiusKm)
                ->sortBy('distance_km')
                ->values();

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

        $reports = $query->latest()->paginate($this->perPage($request));

        return $this->paginated($reports);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pet_id' => ['nullable', 'integer', 'exists:pets,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'last_seen_address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lost_date' => ['required', 'date'],
            'contact_phone' => ['required', 'string', 'max:20'],
            'reward' => ['nullable', 'numeric', 'min:0'],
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
                    $images[] = $this->storeUploadedFile($file, 'lost_pets');
                }
            }
        }

        $report = LostPetReport::create([
            'user_id' => $request->user()->id,
            'pet_id' => $validated['pet_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'images' => $images ?: null,
            'species' => $validated['species'],
            'breed' => $validated['breed'] ?? null,
            'last_seen_address' => $validated['last_seen_address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'lost_date' => $validated['lost_date'],
            'contact_phone' => $validated['contact_phone'],
            'reward' => $validated['reward'] ?? 0,
            'status' => 'lost',
        ]);

        $report->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar']);

        return $this->success($report, 'Đã đăng tin báo thất lạc thú cưng.', 201);
    }

    public function show(LostPetReport $report): JsonResponse
    {
        $report->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar']);

        return $this->success($report);
    }

    public function update(Request $request, LostPetReport $report): JsonResponse
    {
        if ($report->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền chỉnh sửa tin báo này.', 403);
        }

        $validated = $request->validate([
            'pet_id' => ['nullable', 'integer', 'exists:pets,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'species' => ['sometimes', 'required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'last_seen_address' => ['sometimes', 'required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'lost_date' => ['sometimes', 'required', 'date'],
            'contact_phone' => ['sometimes', 'required', 'string', 'max:20'],
            'reward' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', Rule::in(['lost', 'found', 'closed'])],
            'images' => ['nullable', 'array'],
            'images.*' => ['string', 'max:255'],
            'image_files' => ['nullable', 'array'],
            'image_files.*' => ['image', 'max:5120'],
        ]);

        if (array_key_exists('pet_id', $validated) && !empty($validated['pet_id'])) {
            $ownsPet = Pet::where('id', $validated['pet_id'])
                ->where('user_id', $report->user_id)
                ->exists();
            if (!$ownsPet) {
                return $this->error('Thú cưng không thuộc chủ tin báo.', 403);
            }
        }

        $images = array_key_exists('images', $validated) ? ($validated['images'] ?? []) : ($report->images ?? []);
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                if ($file && $file->isValid()) {
                    $images[] = $this->storeUploadedFile($file, 'lost_pets');
                }
            }
        }

        unset($validated['image_files']);
        if (array_key_exists('images', $validated) || $request->hasFile('image_files')) {
            $validated['images'] = $images ?: null;
        }

        $report->update($validated);
        $report->load(['user:id,full_name,avatar,phone', 'pet:id,name,species,breed,avatar']);

        return $this->success($report, 'Cập nhật tin báo thất lạc thành công.');
    }

    public function updateStatus(Request $request, LostPetReport $report): JsonResponse
    {
        if ($report->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền cập nhật trạng thái tin báo này.', 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['lost', 'found', 'closed'])],
        ]);

        $report->update(['status' => $validated['status']]);

        return $this->success($report, 'Cập nhật trạng thái tin báo thành công.');
    }

    public function destroy(Request $request, LostPetReport $report): JsonResponse
    {
        if ($report->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa tin báo này.', 403);
        }

        $report->delete();

        return $this->success(null, 'Đã xóa tin báo thất lạc.');
    }
}
