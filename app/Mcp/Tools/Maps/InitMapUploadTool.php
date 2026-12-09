<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\InitMapUpload;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Reserve a map image upload. Returns upload_url, image_url, and object_key. PUT the raw image '.
    'bytes to upload_url with the same Content-Type and Cache-Control headers, then pass image_url to '.
    'create_map or update_map. PNG, JPEG, WebP, GIF, and AVIF up to 50 MB.'
)]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(false)]
#[IsOpenWorld(false)]
class InitMapUploadTool extends Tool
{
    protected function action(): InitMapUpload
    {
        return InitMapUpload::make();
    }
}
