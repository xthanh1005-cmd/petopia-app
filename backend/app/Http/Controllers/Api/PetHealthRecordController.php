<?php

namespace App\Http\Controllers\Api;

use App\Models\Pet;
use App\Models\PetHealthRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PetHealthRecordController extends ApiController
{
    public function index(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xem hồ sơ y tế của thú cưng này.', 403);
        }

        $query = $pet->healthRecords();

        if ($type = trim((string) $request->query('record_type', ''))) {
            $query->where('record_type', $type);
        }

        $records = $query->orderByDesc('record_date')->orderByDesc('id')->paginate($this->perPage($request));

        return $this->paginated($records);
    }

    public function store(Request $request, Pet $pet): JsonResponse
    {
        if ($pet->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền thêm hồ sơ y tế cho thú cưng này.', 403);
        }

        $validated = $request->validate([
            'record_type' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'clinic_name' => ['nullable', 'string', 'max:200'],
            'record_date' => ['required', 'date'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:record_date'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'attachment_url' => ['nullable', 'string', 'max:255'],
        ]);

        $attachmentUrl = $request->hasFile('attachment')
            ? $this->storeUploadedFile($request->file('attachment'), 'health')
            : ($validated['attachment_url'] ?? null);

        $record = $pet->healthRecords()->create([
            'record_type' => $validated['record_type'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'clinic_name' => $validated['clinic_name'] ?? null,
            'record_date' => $validated['record_date'],
            'next_due_date' => $validated['next_due_date'] ?? null,
            'attachment_url' => $attachmentUrl,
        ]);

        return $this->success($record, 'Đã thêm hồ sơ sức khỏe.', 201);
    }

    public function show(Request $request, PetHealthRecord $record): JsonResponse
    {
        $record->load('pet');

        if ($record->pet?->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xem hồ sơ sức khỏe này.', 403);
        }

        return $this->success($record);
    }

    public function update(Request $request, PetHealthRecord $record): JsonResponse
    {
        $record->load('pet');

        if ($record->pet?->user_id !== $request->user()->id) {
            return $this->error('Bạn không có quyền chỉnh sửa hồ sơ sức khỏe này.', 403);
        }

        $validated = $request->validate([
            'record_type' => ['sometimes', 'required', 'string', 'max:50'],
            'title' => ['sometimes', 'required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'clinic_name' => ['nullable', 'string', 'max:200'],
            'record_date' => ['sometimes', 'required', 'date'],
            'next_due_date' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'max:10240'],
            'attachment_url' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment_url'] = $this->storeUploadedFile($request->file('attachment'), 'health');
        }
        unset($validated['attachment']);

        $record->update($validated);

        return $this->success($record, 'Cập nhật hồ sơ sức khỏe thành công.');
    }

    public function destroy(Request $request, PetHealthRecord $record): JsonResponse
    {
        $record->load('pet');

        if ($record->pet?->user_id !== $request->user()->id && !$this->isAdminOrMod($request->user())) {
            return $this->error('Bạn không có quyền xóa hồ sơ sức khỏe này.', 403);
        }

        $record->delete();

        return $this->success(null, 'Đã xóa hồ sơ sức khỏe.');
    }
}
