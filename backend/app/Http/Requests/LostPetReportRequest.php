<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LostPetReportRequest extends FormRequest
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
            'last_seen_address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'lost_date' => 'required|date',
            'contact_phone' => 'required|string|max:20',
            'reward' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',
        ];
    }
}