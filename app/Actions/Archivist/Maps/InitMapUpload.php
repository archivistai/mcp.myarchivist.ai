<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\WriteApiAction;
use App\Data\MapUploadData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class InitMapUpload extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'content_type' => ['required', 'string'],
            'byte_size' => ['required', 'integer'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->forApp()->post('/api/v1/maps/upload', $input->all());
    }

    protected function map(array $data): MapUploadData
    {
        return new MapUploadData($data);
    }
}
