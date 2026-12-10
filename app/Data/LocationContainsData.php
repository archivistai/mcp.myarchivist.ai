<?php

namespace App\Data;

class LocationContainsData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'ok' => ['required', 'boolean'],
            'inside' => ['nullable', 'boolean'],
            'reason' => ['nullable', 'string'],
            'message' => ['nullable', 'string'],
            'inner' => ['nullable', 'array'],
            'outer' => ['nullable', 'array'],
            'matches' => ['nullable', 'array'],
        ];
    }
}
