<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\ApiAction;
use App\Data\MapData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class GetMap extends ApiAction
{
    public static function rules(): array
    {
        return [
            'map_id' => ['required', 'string'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->forApp()->get('/api/v1/maps/'.$input->string('map_id'));
    }

    protected function map(array $data): MapData
    {
        return new MapData($data);
    }
}
