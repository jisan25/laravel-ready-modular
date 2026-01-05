<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class RouteGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $content = <<<PHP
<?php

use Illuminate\Support\Facades\Route;
use App\Modules\\{$context->name}\Controllers\Api\\{$context->name}Controller;

Route::apiResource('{$context->table}', {$context->name}Controller::class);
PHP;

        $this->fs->put("{$context->path}/Routes/api.php", $content);
    }
}
