<?php

namespace Jisan\LaravelReadyModular\Generator\Context;

use Illuminate\Support\Str;

final class ModuleContext
{
    public string $name;
    public string $table;
    public string $path;
    public string $moduleType;
    public string $serviceType;

    public function __construct(
        string $name,
        string $moduleType = 'crud',
        string $serviceType = 'plain'
    ) {
        $this->name        = Str::studly($name);
        $this->table       = Str::plural(Str::snake($this->name));
        $this->moduleType  = $moduleType;
        $this->serviceType = $serviceType;
        $this->path        = app_path("Modules/{$this->name}");
    }
}
