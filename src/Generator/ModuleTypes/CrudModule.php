<?php

namespace Jisan\LaravelReadyModular\Generator\ModuleTypes;

use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Jisan\LaravelReadyModular\Generator\Contracts\GeneratorInterface;
use Jisan\LaravelReadyModular\Generator\ServiceTypes\ServiceGeneratorContract;

class CrudModule implements GeneratorInterface
{
    public function __construct(private iterable $generators) {}

    public function generate(ModuleContext $context, ?ServiceGeneratorContract $serviceStrategy = null): void
    {
        foreach ($this->generators as $generator) {
            $generator->generate($context, $serviceStrategy);
        }
    }
}
