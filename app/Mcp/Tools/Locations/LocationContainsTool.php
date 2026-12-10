<?php

namespace App\Mcp\Tools\Locations;

use App\Actions\Archivist\Locations\LocationContains;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Whether one location is inside another in the parent/child tree. inner and outer are names or ids. '.
    'inside is true only when outer is a strict ancestor. Ambiguous or unknown names set ok to false and '.
    'explain why in message; do not guess.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class LocationContainsTool extends Tool
{
    protected function action(): LocationContains
    {
        return LocationContains::make();
    }
}
