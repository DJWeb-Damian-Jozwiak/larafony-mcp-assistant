<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Core\Helpers\CommandCaller;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating Larafony migrations via make:migration command.
 */
class MakeMigrationTool
{
    public function __construct(
        private readonly CommandCaller $commandCaller,
    ) {
    }

    #[McpTool(
        name: 'make_migration',
        description: 'Generate a new database migration file for schema changes',
    )]
    public function make(
        #[Schema(description: 'Migration name (e.g., create_users_table, add_email_to_users)', type: 'string')]
        string $name,
    ): TextContent {
        try {
            $exitCode = $this->commandCaller->call('make:migration', [$name]);

            if ($exitCode === 0) {
                $message = "Migration '{$name}' created successfully!\n\n";
                $message .= "Next steps:\n";
                $message .= "1. Edit the migration file to define your schema\n";
                $message .= "2. Run 'php bin/larafony migrate' to execute\n\n";
                $message .= "Common column types:\n";
                $message .= "- \$table->id() - Auto-incrementing primary key\n";
                $message .= "- \$table->string('name') - VARCHAR column\n";
                $message .= "- \$table->text('content') - TEXT column\n";
                $message .= "- \$table->integer('count') - INT column\n";
                $message .= "- \$table->timestamps() - created_at, updated_at\n";

                return new TextContent($message);
            }

            return new TextContent("Error: Failed to create migration (exit code: {$exitCode})");
        } catch (\Throwable $e) {
            return new TextContent("Error: {$e->getMessage()}");
        }
    }
}
