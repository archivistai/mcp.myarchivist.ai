<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\ApiAction;
use App\Data\NearestLocationsData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class NearestLocations extends ApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'location' => ['nullable', 'string'],
            'map_id' => ['nullable', 'string'],
            'x' => ['nullable', 'numeric'],
            'y' => ['nullable', 'numeric'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->get('/v1/maps/nearest', $input->all());
    }

    protected function map(array $data): NearestLocationsData
    {
        return new NearestLocationsData($data);
    }
}
