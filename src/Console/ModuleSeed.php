<?php

namespace Jisan\LaravelReadyModular\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ModuleSeed extends Command
{
    protected $signature = 'module:seed {module}';
    protected $description = 'Run seeder for a specific module';

    public function handle()
    {
        $module = $this->argument('module');
        $seederClass = "App\\Modules\\{$module}\\Seeders\\ModuleSeeder";

        if (!class_exists($seederClass)) {
            $this->error("Seeder not found for module: {$module}");
            return;
        }

        Artisan::call('db:seed', [
            '--class' => $seederClass,
        ]);

        $this->info("✅ Seeder executed for module: {$module}");
    }
}
