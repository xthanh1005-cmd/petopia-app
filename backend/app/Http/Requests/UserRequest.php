<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id' => 'nullable|exists:roles,id',
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:191|unique:users,email',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'password' => 'nullable|string|min:6',
            'avatar' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
        ];
    }
}