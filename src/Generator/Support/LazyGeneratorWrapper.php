<?php

namespace Jisan\LaravelReadyModular\Generator\Support;

class LazyGeneratorWrapper
{
    private $instance = null;

    public function __construct(private \Closure $factory) {}

    /**
     * Resolve the actual generator and call generate()
     */
    public function generate($context): void
    {
        if ($this->instance === null) {
            $this->instance = ($this->factory)();
        }

        $this->instance->generate($context);
    }
}
