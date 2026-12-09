<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\ListMaps;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List maps in a campaign. Filter by location_id, external_key, or name search. Results omit image bytes and version metadata.')]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class ListMapsTool extends Tool
{
    protected function action(): ListMaps
    {
        return ListMaps::make();
    }
}
