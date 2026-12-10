<?php

namespace App\Mcp\Tools\Locations;

use App\Actions\Archivist\Locations\GetLocationHierarchy;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'What contains a location, plus its ancestors (outside in), parent, children, and descendants. '.
    'Uses the location parent/child tree, not map pins.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class GetLocationHierarchyTool extends Tool
{
    protected function action(): GetLocationHierarchy
    {
        return GetLocationHierarchy::make();
    }
}
