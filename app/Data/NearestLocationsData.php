<?php

namespace App\Data;

class NearestLocationsData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'ok' => ['required', 'boolean'],
            'reason' => ['nullable', 'string'],
            'message' => ['nullable', 'string'],
            'origin' => ['nullable', 'array'],
            'map' => ['nullable', 'array'],
            'results' => ['nullable', 'list'],
            'candidates' => ['nullable', 'list'],
        ];
    }
}
