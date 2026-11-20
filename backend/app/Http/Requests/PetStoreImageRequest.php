<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetStoreImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pet_store_id' => 'required|exists:pet_stores,id',
            'image_url' => 'required|string|max:255',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ];
    }
}