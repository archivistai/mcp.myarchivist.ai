<?php

namespace App\Actions\Archivist\Locations;

use App\Actions\Archivist\ApiAction;
use App\Data\LocationContainsData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class LocationContains extends ApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'inner' => ['required', 'string'],
            'outer' => ['required', 'string'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->get('/v1/locations/contains', $input->all());
    }

    protected function map(array $data): LocationContainsData
    {
        return new LocationContainsData($data);
    }
}
