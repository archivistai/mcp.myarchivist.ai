<?php

namespace App\Data;

class MapUploadData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'upload_url' => ['required', 'string'],
            'image_url' => ['required', 'string'],
            'object_key' => ['required', 'string'],
            'headers' => ['nullable', 'array'],
        ];
    }
}
