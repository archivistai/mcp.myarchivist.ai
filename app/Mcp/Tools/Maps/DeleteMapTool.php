<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\DeleteMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Delete a map and its versions. Child maps that hung from this map are unlinked.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class DeleteMapTool extends Tool
{
    protected function action(): DeleteMap
    {
        return DeleteMap::make();
    }
}
