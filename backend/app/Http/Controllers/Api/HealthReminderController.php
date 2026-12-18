<?php

namespace App\Http\Controllers\Api;

use App\Models\HealthReminder;
use App\Models\Pet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HealthReminderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->healthReminders()
            ->with('pet:id,name,species,avatar');

        if ($petId = $request->query('pet_id')) {
            $query->where('pet_id', (int) $petId);
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        if ($type = trim((string) $request->query('reminder_type', ''))) {
            $query->where('reminder_type', $type);
        }

        if ($request->boolean('upcoming')) {
            $query->where('status', 'pending')
                ->where('reminder_date', '>=', now());
        }

        $reminders = $query->orderBy('reminder_date')->paginate($this->perPage($request));

        return $this->paginated($reminders);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pet_id' => ['required', 'integer', 'exists:pets,id'],
            'title' => ['required', 'string', 'max:200'],
            'reminder_type' => ['required', 'string', 'max:50'],
            'reminder_date' => ['required', 'date'],
            'repeat_type' => ['nullable', Rule::in(['none', 'daily', 'weekly', 'monthly', 'yearly'])],
            'note' => ['nullable', 'string'],
        ]);

        $ownsPet = Pet::where('id', $validated['pet_id'])
            ->where('user_id', $request->user()->id)
            ->exists();

        if (!$ownsPet) {
            return $this->error('Thú cưng không thuộc tài khoản của bạn.', 403);
        }

        $reminder = HealthReminder::create([
            'pet_id' => $validated['pet_id'],
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'reminder_type' => $validated['reminder_type'],
            'reminder_date' => $validated['reminder_date'],
            'repeat_type' => $validated['repeat_type'] ?? 'none',
            'note' => $validated['note'] ?? null,
            'status' => 'pending',
        ]);

        $reminder->load('pet:id,name,species,avatar');

        return $this->success($reminder, 'Đã tạo lịch nhắc chăm sóc.', 201);
    }

    public function show(Request $request, HealthReminder $reminder): JsonResponse
    {
        if ($reminder->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xem lịch nhắc này.', 403);
        }

        $reminder->load('pet:id,name,species,avatar');

        return $this->success($reminder);
    }

    public function update(Request $request, HealthReminder $reminder): JsonResponse
    {
        if ($reminder->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền chỉnh sửa lịch nhắc này.', 403);
        }

        $validated = $request->validate([
            'pet_id' => ['sometimes', 'required', 'integer', 'exists:pets,id'],
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'reminder_type' => ['sometimes', 'required', 'string', 'max:50'],
            'reminder_date' => ['sometimes', 'required', 'date'],
            'repeat_type' => ['nullable', Rule::in(['none', 'daily', 'weekly', 'monthly', 'yearly'])],
            'note' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(['pending', 'completed', 'missed', 'cancelled'])],
        ]);

        if (isset($validated['pet_id'])) {
            $ownsPet = Pet::where('id', $validated['pet_id'])
                ->where('user_id', $request->user()->id)
                ->exists();
            if (!$ownsPet) {
                return $this->error('Thú cưng không thuộc tài khoản của bạn.', 403);
            }
        }

        $reminder->update($validated);
        $reminder->load('pet:id,name,species,avatar');

        return $this->success($reminder, 'Cập nhật lịch nhắc thành công.');
    }

    public function updateStatus(Request $request, HealthReminder $reminder): JsonResponse
    {
        if ($reminder->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền cập nhật trạng thái lịch nhắc này.', 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'completed', 'missed', 'cancelled'])],
        ]);

        $reminder->update(['status' => $validated['status']]);

        return $this->success($reminder, 'Cập nhật trạng thái lịch nhắc thành công.');
    }

    public function destroy(Request $request, HealthReminder $reminder): JsonResponse
    {
        if ($reminder->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa lịch nhắc này.', 403);
        }

        $reminder->delete();

        return $this->success(null, 'Đã xóa lịch nhắc.');
    }
}
