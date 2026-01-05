<?php

namespace Jisan\LaravelReadyModular\Generator\ServiceTypes;

use Jisan\LaravelReadyModular\Generator\Contracts\ServiceTypeInterface;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Jisan\LaravelReadyModular\Generator\Generators\Services\PlainServiceGenerator;

class PlainService implements ServiceTypeInterface
{
    public function __construct(
        private PlainServiceGenerator $generator
    ) {}

    public function generate(ModuleContext $context): void
    {
        $this->generator->generate($context);
    }
}
