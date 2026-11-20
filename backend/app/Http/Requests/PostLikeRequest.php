<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostLikeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'post_id' => 'required|exists:posts,id',
            'user_id' => 'required|exists:users,id',
        ];
    }
}