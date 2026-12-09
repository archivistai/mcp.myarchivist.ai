<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\ApiAction;
use App\Collections\ArchivistDtoCollection;
use App\Data\MapData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class ListMaps extends ApiAction
{
    public static function rules(): array
    {
        return array_merge(self::paginationRules(), [
            'campaign_id' => ['required', 'string'],
            'location_id' => ['nullable', 'string'],
            'external_key' => ['nullable', 'string'],
            'search' => ['nullable', 'string'],
        ]);
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->forApp()->get('/api/v1/maps', $input->all());
    }

    /**
     * @return ArchivistDtoCollection<int, MapData>
     */
    protected function map(array $data): ArchivistDtoCollection
    {
        return ArchivistDtoCollection::make(
            collect($data['data'] ?? [])->map(fn (array $item) => new MapData($item))
        );
    }
}
