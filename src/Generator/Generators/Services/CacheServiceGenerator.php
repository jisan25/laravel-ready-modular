<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Services;

use Illuminate\Support\Facades\Cache;
use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class CacheServiceGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Services;

use App\Modules\\{$context->name}\Models\\{$context->name};
use Illuminate\Support\Facades\Cache;

class {$context->name}Service
{
    protected string \$tag = '{$context->table}';

    public function paginate(int \$page = 1, int \$perPage = 10)
    {
        return Cache::tags(\$this->tag)->remember(
            "page_\$page",
            600,
            fn () => {$context->name}::paginate(\$perPage)
        );
    }

    public function find(int \$id)
    {
        return Cache::tags(\$this->tag)->remember(
            "id_\$id",
            600,
            fn () => {$context->name}::findOrFail(\$id)
        );
    }

    public function create(array \$data)
    {
        \$record = {$context->name}::create(\$data);
        Cache::tags(\$this->tag)->flush();
        return \$record;
    }

    public function update(int \$id, array \$data)
    {
        \$record = {$context->name}::findOrFail(\$id);
        \$record->update(\$data);
        Cache::tags(\$this->tag)->flush();
        return \$record;
    }

    public function delete(int \$id): bool
    {
        \$deleted = {$context->name}::findOrFail(\$id)->delete();
        Cache::tags(\$this->tag)->flush();
        return \$deleted;
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Services/{$context->name}Service.php",
            $content
        );
    }
}
