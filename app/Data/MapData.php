<?php

namespace App\Data;

class MapData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'id' => ['required', 'string'],
            'campaign_id' => ['required', 'string'],
            'location_id' => ['nullable', 'string'],
            'name' => ['required', 'string'],
            'scale' => ['required', 'string'],
            'revision' => ['required', 'integer'],
            'image_url' => ['nullable', 'string'],
            'width' => ['nullable', 'integer'],
            'height' => ['nullable', 'integer'],
            'content_type' => ['nullable', 'string'],
            'external_key' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'created_at' => ['required', 'string'],
            'updated_at' => ['nullable', 'string'],
            'display_distance_unit' => ['nullable', 'string'],
            'extent_width_km' => ['nullable', 'numeric'],
            'extent_height_km' => ['nullable', 'numeric'],
            'rotation_degrees' => ['nullable', 'numeric'],
            'versions' => ['nullable', 'list'],
            'placements' => ['nullable', 'list'],
        ];
    }
}
