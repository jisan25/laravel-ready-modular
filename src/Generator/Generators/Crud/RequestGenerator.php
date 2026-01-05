<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class RequestGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $param = strtolower($context->name);

        $content = <<<PHP
<?php

namespace App\Modules\\{$context->name}\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class {$context->name}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        \$id = \$this->route('{$param}');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('{$context->table}', 'name')->ignore(\$id),
            ],
        ];
    }
}
PHP;

        $this->fs->put(
            "{$context->path}/Requests/{$context->name}Request.php",
            $content
        );
    }
}
