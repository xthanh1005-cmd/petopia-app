<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pet_id' => 'required|exists:pets,id',
            'image_url' => 'required|string|max:255',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ];
    }
}