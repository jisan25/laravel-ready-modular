<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class ModelGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Models;

use Illuminate\Database\Eloquent\Model;

class {$context->name} extends Model
{
    protected \$guarded = [];
}
PHP;

        $this->fs->put(
            "{$context->path}/Models/{$context->name}.php",
            $content
        );
    }
}
