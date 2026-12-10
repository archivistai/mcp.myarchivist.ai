<?php

namespace App\Data;

class LocationHierarchyData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'ok' => ['required', 'boolean'],
            'reason' => ['nullable', 'string'],
            'message' => ['nullable', 'string'],
            'location' => ['nullable', 'array'],
            'parent' => ['nullable', 'array'],
            'ancestors' => ['nullable', 'list'],
            'children' => ['nullable', 'list'],
            'descendants' => ['nullable', 'list'],
            'descendants_truncated' => ['nullable', 'boolean'],
        ];
    }
}
