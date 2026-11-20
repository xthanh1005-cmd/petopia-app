<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdoptionPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'pet_id' => 'nullable|exists:pets,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'species' => 'required|string|max:50',
            'breed' => 'nullable|string|max:100',
            'age_description' => 'nullable|string|max:100',
            'gender' => 'nullable|in:male,female,unknown',
            'health_status' => 'nullable|string',
            'adoption_conditions' => 'nullable|string',
            'contact_phone' => 'required|string|max:20',
            'status' => 'nullable|string|max:50',
        ];
    }
}