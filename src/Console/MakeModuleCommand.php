<?php

namespace Jisan\LaravelReadyModular\Console;

use Illuminate\Console\Command;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Jisan\LaravelReadyModular\Generator\ModuleGenerator;
use Jisan\LaravelReadyModular\Generator\Support\Filesystem;

class MakeModuleCommand extends Command
{
    protected $signature = 'make:module
        {name : Module name}
        {--type=crud : Module type (crud, auth)}
        {--service=plain : Service type (plain, cache)}';

    protected $description = 'Generate a ready-to-use Laravel module';

    public function __construct(
        private ModuleGenerator $generator,
        private Filesystem $fs
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $context = new ModuleContext(
            $this->argument('name'),
            $this->option('type') ?? 'crud',
            $this->option('service') ?? 'plain'
        );

        if ($this->fs->exists($context->path)) {
            $this->error("❌ Module {$context->name} already exists.");
            return self::FAILURE;
        }

        $this->generator->generate($context);

        $this->info("✅ Module {$context->name} generated ({$context->moduleType}, {$context->serviceType})");

        return self::SUCCESS;
    }
}

