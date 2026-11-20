<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'conversation_id' => 'required|exists:conversations,id',
            'sender_id' => 'required|exists:users,id',
            'message_type' => 'required|string|max:50',
            'content' => 'nullable|string',
            'attachment_url' => 'nullable|string|max:255',
            'read_at' => 'nullable|date',
        ];
    }
}