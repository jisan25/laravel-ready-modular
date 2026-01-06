<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class SeederGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $moduleName = $context->name;
        $modelClass = $moduleName;
        $seederClass = $moduleName . 'Seeder';

        $content = <<<PHP
<?php

namespace App\Modules\\{$moduleName}\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\\{$moduleName}\Models\\{$modelClass};

class {$seederClass} extends Seeder
{
    public function run(): void
    {
        \$items = [
            ['name' => 'Item 1'],
            ['name' => 'Item 2'],
            ['name' => 'Item 3'],
            ['name' => 'Item 4'],
            ['name' => 'Item 5'],
        ];

        foreach (\$items as \$item) {
            {$modelClass}::create(\$item);
        }
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Seeders/{$seederClass}.php",
            $content
        );
    }
}
