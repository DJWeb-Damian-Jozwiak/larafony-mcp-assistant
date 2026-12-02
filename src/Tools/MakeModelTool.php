<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Core\Helpers\CommandCaller;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating Larafony models via make:model command.
 */
class MakeModelTool
{
    public function __construct(
        private readonly CommandCaller $commandCaller,
    ) {
    }

    #[McpTool(
        name: 'make_model',
        description: 'Generate a new Larafony Eloquent-style model with optional migration',
    )]
    public function make(
        #[Schema(description: 'Model name in PascalCase (e.g., User, BlogPost, ProductCategory)', type: 'string')]
        string $name,
        #[Schema(description: 'Also generate a migration file for this model', type: 'boolean')]
        bool $migration = false,
    ): TextContent {
        $options = [];

        if ($migration) {
            $options['--migration'] = true;
        }

        try {
            $exitCode = $this->commandCaller->call('make:model', [$name], $options);

            if ($exitCode === 0) {
                $message = "Model '{$name}' created successfully!\n\n";
                $message .= "Next steps:\n";
                $message .= "1. Define your model properties and relationships\n";
                $message .= "2. Add fillable/guarded arrays for mass assignment\n";

                if ($migration) {
                    $message .= "3. Edit the generated migration to add columns\n";
                    $message .= "4. Run 'php bin/larafony migrate' to create the table\n";
                }

                return new TextContent($message);
            }

            return new TextContent("Error: Failed to create model (exit code: {$exitCode})");
        } catch (\Throwable $e) {
            return new TextContent("Error: {$e->getMessage()}");
        }
    }
}
