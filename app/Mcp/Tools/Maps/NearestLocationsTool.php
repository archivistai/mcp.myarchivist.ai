<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\NearestLocations;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Nearest locations pinned on the same map as a location, or as a point (map_id plus x and y, 0–1). '.
    'Real-world distance and bearing need a map scale. If the scale is missing, results are ordered by '.
    'pin distance and message explains that kilometers or miles cannot be given.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class NearestLocationsTool extends Tool
{
    protected function action(): NearestLocations
    {
        return NearestLocations::make();
    }
}
