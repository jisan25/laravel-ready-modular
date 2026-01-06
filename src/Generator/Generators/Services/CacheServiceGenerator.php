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
        $modelClass = $context->name;
        $serviceClass = $context->name . 'Service';

        // Ensure Services directory exists
        $dir = "{$context->path}/Services";
        if (! $this->fs->exists($dir)) {
            $this->fs->makeDir($dir);
        }

        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Services;

use App\Modules\\{$context->name}\Models\\{$modelClass};
use Illuminate\Support\Facades\Cache;

class {$serviceClass}
{
    protected \$model;

    public function __construct()
    {
        \$this->model = new {$modelClass}();
    }

    /* ==========================================================
     | Read Operations (Cached)
     |========================================================== */

    public function getPaginatedDataWithCache(int \$page, int \$perPage = 10)
    {
        \$cacheKey = \$this->getPaginationCacheKey(\$page);

        return Cache::tags(\$this->getCacheTag())->remember(
            \$cacheKey,
            \$this->getCacheTtl(),
            fn() => \$this->getPaginatedData(\$perPage)
        );
    }

    public function getPaginatedData(int \$perPage = 10)
    {
        return \$this->model->orderBy('id','desc')->paginate(\$perPage);
    }

    public function getAll()
    {
        return \$this->model->all();
    }

    public function getById(int \$id)
    {
        \$cacheKey = \$this->getByIdCacheKey(\$id);

        return Cache::tags(\$this->getCacheTag())->remember(
            \$cacheKey,
            \$this->getCacheTtl(),
            fn() => \$this->model->findOrFail(\$id)
        );
    }

    /* ==========================================================
     | Write Operations (Invalidate Cache)
     |========================================================== */

    public function create(array \$data)
    {
        \$record = \$this->model->create(\$data);
        \$this->flushCache();
        return \$record;
    }

    public function update(int \$id, array \$data)
    {
        \$record = \$this->model->findOrFail(\$id);
        \$record->update(\$data);
        \$this->flushCache();
        return \$record;
    }

    public function delete(int \$id): bool
    {
        \$record = \$this->model->findOrFail(\$id);
        \$deleted = \$record->delete();
        \$this->flushCache();
        return \$deleted;
    }

    /* ==========================================================
     | Cache Helpers
     |========================================================== */

    protected function getCacheTag(): string
    {
        return strtolower(class_basename(\$this->model)); // e.g. "country"
    }

    protected function getPaginationCacheKey(int \$page): string
    {
        return \$this->getCacheTag() . "_paginated_page_\${page}";
    }

    protected function getByIdCacheKey(int \$id): string
    {
        return \$this->getCacheTag() . "_by_id_\${id}";
    }

    protected function getCacheTtl(): int
    {
        return config(strtolower(class_basename(\$this->model)) . '_cache.ttl', 600);
    }

    /* ==========================================================
     | Cache Invalidation
     |========================================================== */

    protected function flushCache(): void
    {
        Cache::tags(\$this->getCacheTag())->flush();
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Services/{$serviceClass}.php",
            $content
        );
    }
}
