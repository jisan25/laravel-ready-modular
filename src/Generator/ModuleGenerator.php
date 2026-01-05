<?php

namespace Jisan\LaravelReadyModular\Generator;

use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class ModuleGenerator
{
    public function __construct(
        private array $modules,
        private array $services
    ) {}

    public function generate(ModuleContext $context): void
    {
        $this->modules[$context->moduleType]->generate($context);
        $this->services[$context->serviceType]->generate($context);
    }
}
