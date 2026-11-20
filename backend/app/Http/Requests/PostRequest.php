<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:post_categories,id',
            'content' => 'required|string',
            'visibility' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
        ];
    }
}