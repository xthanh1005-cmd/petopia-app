<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_id' => 'required|exists:users,id',
            'target_type' => 'required|string|max:100',
            'target_id' => 'required|integer',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string|max:50',
            'handled_by' => 'nullable|exists:users,id',
            'handled_at' => 'nullable|date',
        ];
    }
}