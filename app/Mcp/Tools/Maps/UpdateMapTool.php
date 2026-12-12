<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\UpdateMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Update an existing map name, scale, or image. Read the map first and supply its expected_revision. For a replacement image supply the image_url returned by a completed Archivist map upload.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsIdempotent(false)]
#[IsOpenWorld(false)]
class UpdateMapTool extends Tool
{
    protected function action(): UpdateMap
    {
        return UpdateMap::make();
    }
}
