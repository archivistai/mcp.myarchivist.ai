<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\MapDistance;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'How far it is between two locations pinned on the same map, in that map\'s units. '.
    'Pass names or location ids as from and to. The distance is the straight line from their '.
    'pins times the map scale (extent width and height in kilometers). Miles use kilometers / 1.609344. '.
    'If ok is false, say the message: the scale may be missing, a location may not be placed, the pins '.
    'may be on different maps, or the names may be ambiguous. Pass map_id when they share more than one map.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class MapDistanceTool extends Tool
{
    protected function action(): MapDistance
    {
        return MapDistance::make();
    }
}
