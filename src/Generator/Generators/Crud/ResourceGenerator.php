<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class ResourceGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class {$context->name}Resource extends JsonResource
{
    public function toArray(\$request): array
    {
        return [
            'id' => \$this->id,
            'name' => \$this->name,
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ];
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Resources/{$context->name}Resource.php",
            $content
        );
    }
}
