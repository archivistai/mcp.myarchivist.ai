<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\CreateMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Create a map attached to a location. Upload the image first with init_map_upload, PUT the bytes '.
    'to upload_url, then pass the returned image_url. A repeated external_key updates that map instead '.
    'of creating a second one. Do not send inline image data.'
)]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(false)]
#[IsOpenWorld(false)]
class CreateMapTool extends Tool
{
    protected function action(): CreateMap
    {
        return CreateMap::make();
    }
}
