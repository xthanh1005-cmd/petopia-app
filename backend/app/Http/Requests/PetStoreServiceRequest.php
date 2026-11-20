<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetStoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pet_store_id' => 'required|exists:pet_stores,id',
            'service_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price_from' => 'nullable|numeric',
            'price_to' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',
        ];
    }
}