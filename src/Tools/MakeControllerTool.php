<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Core\Helpers\CommandCaller;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating Larafony controllers via make:controller command.
 */
class MakeControllerTool
{
    public function __construct(
        private readonly CommandCaller $commandCaller,
    ) {
    }

    #[McpTool(
        name: 'make_controller',
        description: 'Generate a new Larafony controller. Creates PSR-15 compatible controllers with proper namespacing.',
    )]
    public function make(
        #[Schema(description: 'Controller name (e.g., UserController, Api/ProductController)', type: 'string')]
        string $name,
        #[Schema(description: 'Generate resource controller with CRUD actions', type: 'boolean')]
        bool $resource = false,
        #[Schema(description: 'Generate API controller (JSON responses)', type: 'boolean')]
        bool $api = false,
    ): TextContent {
        $options = [];

        if ($resource) {
            $options['--resource'] = true;
        }

        if ($api) {
            $options['--api'] = true;
        }

        try {
            $exitCode = $this->commandCaller->call('make:controller', [$name], $options);

            if ($exitCode === 0) {
                $message = "Controller '{$name}' created successfully!\n\n";
                $message .= "Next steps:\n";
                $message .= "1. Add routes in routes/web.php or routes/api.php\n";
                $message .= "2. Implement your business logic in the controller\n";

                if ($resource) {
                    $message .= "\nGenerated CRUD actions: index, show, create, store, edit, update, destroy\n";
                }

                return new TextContent($message);
            }

            return new TextContent("Error: Failed to create controller (exit code: {$exitCode})");
        } catch (\Throwable $e) {
            return new TextContent("Error: {$e->getMessage()}");
        }
    }
}
