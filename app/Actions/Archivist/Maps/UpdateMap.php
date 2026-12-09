<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\WriteApiAction;
use App\Data\MapData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class UpdateMap extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'map_id' => ['required', 'string'],
            'name' => ['nullable', 'string'],
            'scale' => ['nullable', 'string'],
            'location_id' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
            'external_key' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'content_type' => ['nullable', 'string'],
            'byte_size' => ['nullable', 'integer'],
            'width' => ['nullable', 'integer'],
            'height' => ['nullable', 'integer'],
            'expected_revision' => ['nullable', 'integer'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->forApp()->patch(
            '/api/v1/maps/'.$input->string('map_id'),
            $input->except('map_id'),
        );
    }

    protected function map(array $data): MapData
    {
        return new MapData($data);
    }
}
