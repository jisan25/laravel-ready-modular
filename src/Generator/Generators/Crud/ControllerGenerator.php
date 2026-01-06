<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\ModuleGenerator;
use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;
use Jisan\LaravelReadyModular\Generator\Contracts\GeneratorInterface;
use Jisan\LaravelReadyModular\Generator\ServiceTypes\ServiceGeneratorContract;

class ControllerGenerator implements GeneratorInterface
{
    public function __construct(private Filesystem $fs, private ModuleGenerator $moduleGenerator) {}

    public function generate(ModuleContext $context, ?ServiceGeneratorContract $serviceStrategy = null): void
    {
        $module   = $context->name;
        $service  = "{$module}Service";
        $request  = "{$module}Request";
        $resource = "{$module}Resource";

        if (!$serviceStrategy) {
            throw new \Exception("Service strategy required for ControllerGenerator");
        }

        $indexCall = $serviceStrategy->indexMethodCall($context);
        $showCall  = $serviceStrategy->showMethodCall($context);

        $content = <<<PHP
<?php

namespace App\Modules\\{$module}\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\\{$module}\Requests\\{$request};
use App\Modules\\{$module}\Resources\\{$resource};
use App\Modules\\{$module}\Services\\{$service};
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class {$module}Controller extends Controller
{
    public function __construct(
        private readonly {$service} \$service
    ) {}

    public function index(Request \$request): AnonymousResourceCollection
    {
        \$page = (int) \$request->get('page', 1);

        \$data = {$indexCall};

        return {$resource}::collection(\$data);
    }

    public function store({$request} \$request): JsonResponse
    {
        \$record = \$this->service->create(\$request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Record created successfully.',
            'data'    => new {$resource}(\$record),
        ]);
    }

    public function show(int \$id): {$resource}
    {
        return new {$resource}(
            {$showCall}
        );
    }

    public function update({$request} \$request, int \$id): JsonResponse
    {
        \$record = \$this->service->update(\$id, \$request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Record updated successfully.',
            'data'    => new {$resource}(\$record),
        ]);
    }

    public function destroy(int \$id): JsonResponse
    {
        \$this->service->delete(\$id);

        return response()->json([
            'success' => true,
            'message' => 'Record deleted successfully.',
        ]);
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Controllers/Api/{$module}Controller.php",
            $content
        );
    }
}
