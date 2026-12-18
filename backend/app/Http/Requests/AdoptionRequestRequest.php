<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdoptionRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'adoption_post_id' => 'required|exists:adoption_posts,id',
            'requester_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'living_conditions' => 'nullable|string',
            'living_images' => 'nullable|array',
            'living_images.*' => 'string',
            'experience' => 'nullable|string',
            'contact_phone' => 'required|string|max:20',
            'status' => 'nullable|string|max:50',
            'admin_note' => 'nullable|string',
        ];
    }
}