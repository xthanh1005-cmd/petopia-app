<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:100',
            'species' => 'required|string|max:50',
            'breed' => 'nullable|string|max:100',
            'gender' => 'nullable|in:male,female,unknown',
            'date_of_birth' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'color' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'avatar' => 'nullable|string',
            'status' => 'nullable|string|max:50',
        ];
    }
}