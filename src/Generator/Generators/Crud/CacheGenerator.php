<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class CacheGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $content = <<<PHP
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cache TTL (seconds)
    |--------------------------------------------------------------------------
    |
    | How long the {$context->name} module cache should live.
    |
    */

    'ttl' => 600,

];
PHP;

        $this->fs->put(
            "{$context->path}/Config/cache.php",
            $content
        );
    }
}
