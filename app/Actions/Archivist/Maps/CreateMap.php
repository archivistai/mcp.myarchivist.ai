<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\WriteApiAction;
use App\Data\MapData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class CreateMap extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'location_id' => ['required', 'string'],
            'name' => ['required', 'string'],
            'scale' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'external_key' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'content_type' => ['nullable', 'string'],
            'byte_size' => ['nullable', 'integer'],
            'width' => ['nullable', 'integer'],
            'height' => ['nullable', 'integer'],
            'extent_width_km' => ['nullable', 'numeric'],
            'extent_height_km' => ['nullable', 'numeric'],
            'display_distance_unit' => ['nullable', 'string'],
            'rotation_degrees' => ['nullable', 'numeric'],
            'placements' => ['nullable', 'list'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->post('/v1/maps', $input->all());
    }

    protected function map(array $data): MapData
    {
        return new MapData($data);
    }
}
