<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\UpdateMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Update a map name, scale, location, image URL, or external key. Pass expected_revision to reject a stale write.')]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(false)]
#[IsOpenWorld(false)]
class UpdateMapTool extends Tool
{
    protected function action(): UpdateMap
    {
        return UpdateMap::make();
    }
}
