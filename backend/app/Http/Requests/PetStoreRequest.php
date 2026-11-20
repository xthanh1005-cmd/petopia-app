<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'owner_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:pet_store_categories,id',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:191',
            'website' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'province_code' => 'required|string|max:50',
            'district_code' => 'required|string|max:50',
            'ward_code' => 'required|string|max:50',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'opening_hours' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'approved_by' => 'nullable|exists:users,id',
            'approved_at' => 'nullable|date',
        ];
    }
}