<?php

namespace Jisan\LaravelReadyModular\Generator\ModuleTypes;

use Jisan\LaravelReadyModular\Generator\Contracts\ModuleTypeInterface;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class CrudModule implements ModuleTypeInterface
{
    public function __construct(private iterable $generators) {}

    public function generate(ModuleContext $context): void
    {
        foreach ($this->generators as $generator) {
            $generator->generate($context);
        }
    }
}
