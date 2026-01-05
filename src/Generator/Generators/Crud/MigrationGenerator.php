<?php

namespace Jisan\LaravelReadyModular\Generator\Generators\Crud;

use Carbon\Carbon;
use Jisan\LaravelReadyModular\Generator\Support\Filesystem;
use Jisan\LaravelReadyModular\Generator\Context\ModuleContext;

class MigrationGenerator
{
    public function __construct(private Filesystem $fs) {}

    public function generate(ModuleContext $context): void
    {
        $timestamp = Carbon::now()->format('Y_m_d_His');
        $file = "{$timestamp}_create_{$context->table}_table.php";

        $content = <<<PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('{$context->table}', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{$context->table}');
    }
};
PHP;

        $this->fs->put("{$context->path}/Migrations/{$file}", $content);
    }
}
