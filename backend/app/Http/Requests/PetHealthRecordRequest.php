<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetHealthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pet_id' => 'required|exists:pets,id',
            'record_type' => 'required|string|max:50',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'clinic_name' => 'nullable|string|max:200',
            'record_date' => 'required|date',
            'next_due_date' => 'nullable|date',
            'attachment_url' => 'nullable|string|max:255',
        ];
    }
}