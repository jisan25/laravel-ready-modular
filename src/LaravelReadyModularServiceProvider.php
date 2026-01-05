<?php

namespace Jisan\LaravelReadyModular;

use Illuminate\Support\ServiceProvider;
use Jisan\LaravelReadyModular\Console\ModuleSeed;
use Jisan\LaravelReadyModular\Console\ModuleInstall;
use Jisan\LaravelReadyModular\Console\MakeModuleCommand;

/*
|--------------------------------------------------------------------------
| Generators
|--------------------------------------------------------------------------
*/
use Jisan\LaravelReadyModular\Generator\ModuleGenerator;
use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\ModuleTypes\CrudModule;
use Jisan\LaravelReadyModular\Generator\ServiceTypes\CacheService;
use Jisan\LaravelReadyModular\Generator\ServiceTypes\PlainService;
use Jisan\LaravelReadyModular\Generator\Generators\Crud\ModelGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Crud\RouteGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Crud\RequestGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Common\FolderGenerator;

/*
|--------------------------------------------------------------------------
| Module & Service Types
|--------------------------------------------------------------------------
*/
use Jisan\LaravelReadyModular\Generator\Generators\Crud\ResourceGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Crud\MigrationGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Crud\ControllerGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Services\CacheServiceGenerator;
use Jisan\LaravelReadyModular\Generator\Generators\Services\PlainServiceGenerator;

class LaravelReadyModularServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Filesystem::class);

        /*
        |--------------------------------------------------------------------------
        | CRUD Module Generators
        |--------------------------------------------------------------------------
        */
        $this->app->singleton(CrudModule::class, function ($app) {
            return new CrudModule([
                $app->make(FolderGenerator::class),
                $app->make(ModelGenerator::class),
                $app->make(MigrationGenerator::class),
                $app->make(RequestGenerator::class),
                $app->make(ResourceGenerator::class),
                $app->make(ControllerGenerator::class),
                $app->make(RouteGenerator::class),
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Service Types
        |--------------------------------------------------------------------------
        */
        $this->app->singleton(PlainService::class);
        $this->app->singleton(CacheService::class);

        /*
        |--------------------------------------------------------------------------
        | Main Module Generator
        |--------------------------------------------------------------------------
        */
        $this->app->singleton(ModuleGenerator::class, function ($app) {
            return new ModuleGenerator(
                modules: [
                    'crud' => $app->make(CrudModule::class),
                ],
                services: [
                    'plain' => $app->make(PlainService::class),
                    'cache' => $app->make(CacheService::class),
                ]
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Command
        |--------------------------------------------------------------------------
        */
        $this->commands([
            MakeModuleCommand::class,
        ]);
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                ModuleSeed::class,
                ModuleInstall::class,
            ]);
        }
    }
}
