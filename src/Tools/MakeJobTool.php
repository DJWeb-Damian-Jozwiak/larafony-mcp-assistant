<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Web\Config;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating queue job classes.
 */
class MakeJobTool
{
    #[McpTool(
        name: 'make_job',
        description: 'Generate a new queue job class for background processing',
    )]
    public function make(
        #[Schema(description: 'Job class name (e.g., SendWelcomeEmail, ProcessPayment)', type: 'string')]
        string $name,
        #[Schema(description: 'Queue name for this job', type: 'string')]
        string $queue = 'default',
    ): TextContent {
        $basePath = Config::get('app.base_path', getcwd());
        $srcPath = Config::get('app.src_path', 'src');
        $rootNamespace = Config::get('app.root_namespace', 'App');

        $path = $basePath . '/' . $srcPath . '/Jobs/' . $name . '.php';
        $directory = dirname($path);

        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return new TextContent("Error: Cannot create directory {$directory}");
        }

        if (file_exists($path)) {
            return new TextContent("Error: Job already exists at {$path}");
        }

        $content = $this->generateContent($name, $rootNamespace, $queue);
        file_put_contents($path, $content);

        $message = "Job '{$name}' created successfully!\n\n";
        $message .= "File: {$path}\n\n";
        $message .= "Dispatch the job:\n";
        $message .= "\$queue->dispatch(new {$name}(\$data));\n\n";
        $message .= "Process jobs:\n";
        $message .= "php bin/larafony queue:work --queue={$queue}\n";

        return new TextContent($message);
    }

    private function generateContent(string $name, string $rootNamespace, string $queue): string
    {
        return <<<PHP
<?php

declare(strict_types=1);

namespace {$rootNamespace}\\Jobs;

use Larafony\\Framework\\Scheduler\\Contracts\\JobContract;

class {$name} implements JobContract
{
    public function __construct(
        // Add your job data here
    ) {
    }

    public function handle(): void
    {
        // Implement your job logic here
    }

    public function queue(): string
    {
        return '{$queue}';
    }

    public function tries(): int
    {
        return 3;
    }

    public function delay(): int
    {
        return 0;
    }
}
PHP;
    }
}
