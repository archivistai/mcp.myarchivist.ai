<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\ApiAction;
use App\Data\MapDistanceData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class MapDistance extends ApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'from' => ['required', 'string'],
            'to' => ['required', 'string'],
            'map_id' => ['nullable', 'string'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->get('/v1/maps/distance', $input->all());
    }

    protected function map(array $data): MapDistanceData
    {
        return new MapDistanceData($data);
    }
}
