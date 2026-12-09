<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\GetMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Get one map by ID, including its version list and active image URL. Image bytes are not included.')]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class GetMapTool extends Tool
{
    protected function action(): GetMap
    {
        return GetMap::make();
    }
}
