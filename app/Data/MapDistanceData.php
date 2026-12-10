<?php

namespace App\Data;

class MapDistanceData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'ok' => ['required', 'boolean'],
            'reason' => ['nullable', 'string'],
            'message' => ['nullable', 'string'],
            'from' => ['nullable', 'array'],
            'to' => ['nullable', 'array'],
            'map' => ['nullable', 'array'],
            'distance' => ['nullable', 'numeric'],
            'unit' => ['nullable', 'string'],
            'distance_kilometers' => ['nullable', 'numeric'],
            'bearing_degrees' => ['nullable', 'numeric'],
            'bearing' => ['nullable', 'string'],
            'candidates' => ['nullable', 'list'],
        ];
    }
}
