<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Common;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Illuminate\Support\Str;

class ServiceProviderGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $moduleName      = $context->name;
        $moduleNameLower = Str::lower($moduleName);

        $stub = <<<PHP
<?php

namespace App\Modules\\{$moduleName};

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Modules\\{$moduleName}\Services\\{$moduleName}Service;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        \$this->app->singleton({$moduleName}Service::class);

        \$this->mergeConfigFrom(
            __DIR__ . '/Config/cache.php',
            '{$moduleNameLower}_cache'
        );
    }

    public function boot(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(function () {
                \$this->loadRoutesFrom(__DIR__ . '/Routes/api.php');
            });

        \$this->loadMigrationsFrom(__DIR__ . '/Migrations');
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/ModuleServiceProvider.php",
            $stub
        );
    }
}
