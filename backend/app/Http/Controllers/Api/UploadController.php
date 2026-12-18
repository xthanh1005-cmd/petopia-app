<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UploadController extends ApiController
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
            'folder' => [
                'nullable',
                Rule::in(['avatars', 'pets', 'health', 'posts', 'lost_pets', 'adoptions', 'messages', 'stores', 'general']),
            ],
        ]);

        $file = $request->file('file');
        $mimeType = $file->getMimeType();
        $size = $file->getSize();
        $originalName = $file->getClientOriginalName();
        $folder = $validated['folder'] ?? 'general';

        $url = $this->storeUploadedFile($file, $folder);

        return $this->success([
            'url' => $url,
            'filename' => basename($url),
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'size' => $size,
        ], 'Tải tệp lên thành công.', 201);
    }
}
