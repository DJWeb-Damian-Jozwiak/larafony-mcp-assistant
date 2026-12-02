<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Core\Helpers\CommandCaller;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating Larafony console commands via make:command command.
 */
class MakeCommandTool
{
    public function __construct(
        private readonly CommandCaller $commandCaller,
    ) {
    }

    #[McpTool(
        name: 'make_command',
        description: 'Generate a new Larafony console command (CLI tool)',
    )]
    public function make(
        #[Schema(description: 'Command class name (e.g., SendEmails, ProcessQueue)', type: 'string')]
        string $name,
        #[Schema(description: 'Command signature (e.g., emails:send, queue:process)', type: 'string')]
        ?string $signature = null,
    ): TextContent {
        $options = [];

        if ($signature) {
            $options['--command'] = $signature;
        }

        try {
            $exitCode = $this->commandCaller->call('make:command', [$name], $options);

            if ($exitCode === 0) {
                $message = "Command '{$name}' created successfully!\n\n";
                $message .= "Next steps:\n";
                $message .= "1. Implement the run() method with your logic\n";
                $message .= "2. Add #[CommandArgument] and #[CommandOption] attributes\n";
                $message .= "3. Run with: php bin/larafony " . ($signature ?? 'your:command') . "\n\n";
                $message .= "Example usage:\n";
                $message .= "#[AsCommand(name: '" . ($signature ?? 'app:example') . "')]\n";
                $message .= "#[CommandArgument(name: 'name', description: 'User name')]\n";
                $message .= "#[CommandOption(name: 'force', description: 'Force action')]\n";

                return new TextContent($message);
            }

            return new TextContent("Error: Failed to create command (exit code: {$exitCode})");
        } catch (\Throwable $e) {
            return new TextContent("Error: {$e->getMessage()}");
        }
    }
}
