<?php

namespace App\Http\Controllers\Api;

use App\Models\AdoptionPost;
use App\Models\Comment;
use App\Models\LostPetReport;
use App\Models\PetStore;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends ApiController
{
    private const TARGET_MODELS = [
        'post' => Post::class,
        'comment' => Comment::class,
        'pet_store' => PetStore::class,
        'user' => User::class,
        'lost_pet_report' => LostPetReport::class,
        'adoption_post' => AdoptionPost::class,
    ];

    public function myReports(Request $request): JsonResponse
    {
        $reports = Report::query()
            ->where('reporter_id', $request->user()->id)
            ->latest()
            ->paginate($this->perPage($request));

        return $this->paginated($reports);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'target_type' => ['required', Rule::in(array_keys(self::TARGET_MODELS))],
            'target_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $modelClass = self::TARGET_MODELS[$validated['target_type']];
        if (!$modelClass::where('id', $validated['target_id'])->exists()) {
            return $this->error('Đối tượng báo cáo không tồn tại.', 422);
        }

        $report = Report::create([
            'reporter_id' => $request->user()->id,
            'target_type' => $validated['target_type'],
            'target_id' => $validated['target_id'],
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);

        return $this->success($report, 'Đã gửi báo cáo vi phạm.', 201);
    }
}
