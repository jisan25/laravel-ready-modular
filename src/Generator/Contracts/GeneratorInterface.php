<?php

namespace Jisan\LaravelReadyModular\Generator\Contracts;

use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Jisan\LaravelReadyModular\Generator\ServiceTypes\ServiceGeneratorContract;

interface GeneratorInterface
{
    /**
     * @param ModuleContext $context
     * @param ServiceGeneratorContract|null $serviceStrategy Only required for generators that need a service strategy
     */
    public function generate(ModuleContext $context, ?ServiceGeneratorContract $serviceStrategy = null): void;
}
