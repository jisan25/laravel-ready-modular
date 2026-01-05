<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class ControllerGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $service = "{$context->name}Service";

        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\\{$context->name}\Requests\\{$context->name}Request;
use App\Modules\\{$context->name}\Resources\\{$context->name}Resource;
use App\Modules\\{$context->name}\Services\\{$service};

class {$context->name}Controller extends Controller
{
    public function __construct(
        private {$service} \$service
    ) {}

    public function index()
    {
        return {$context->name}Resource::collection(
            \$this->service->paginate()
        );
    }

    public function store({$context->name}Request \$request)
    {
        return new {$context->name}Resource(
            \$this->service->create(\$request->validated())
        );
    }

    public function show(int \$id)
    {
        return new {$context->name}Resource(
            \$this->service->find(\$id)
        );
    }

    public function update({$context->name}Request \$request, int \$id)
    {
        return new {$context->name}Resource(
            \$this->service->update(\$id, \$request->validated())
        );
    }

    public function destroy(int \$id)
    {
        \$this->service->delete(\$id);
        return response()->json(['success' => true]);
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Controllers/Api/{$context->name}Controller.php",
            $content
        );
    }
}
