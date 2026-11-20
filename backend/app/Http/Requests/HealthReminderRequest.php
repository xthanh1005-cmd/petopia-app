<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HealthReminderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pet_id' => 'required|exists:pets,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:200',
            'reminder_type' => 'required|string|max:50',
            'reminder_date' => 'required|date',
            'repeat_type' => 'nullable|string|max:50',
            'note' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ];
    }
}