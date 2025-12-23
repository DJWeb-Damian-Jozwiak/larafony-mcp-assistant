<?php

declare(strict_types=1);

namespace Larafony\McpAssistant;

use Larafony\Framework\Container\Contracts\ContainerContract;
use Larafony\Framework\Container\ServiceProvider;
use Larafony\McpAssistant\Prompts\DebugHelperPrompt;
use Larafony\McpAssistant\Prompts\LearnLarafonyPrompt;
use Larafony\McpAssistant\Resources\FrameworkDocsResource;
use Larafony\McpAssistant\Resources\ProjectStructureResource;
use Larafony\McpAssistant\Tools\MakeCommandTool;
use Larafony\McpAssistant\Tools\MakeControllerTool;
use Larafony\McpAssistant\Tools\MakeJobTool;
use Larafony\McpAssistant\Tools\MakeMigrationTool;
use Larafony\McpAssistant\Tools\MakeModelTool;
use Larafony\McpAssistant\Tools\MakeViewTool;

/**
 * Service provider for Larafony MCP Assistant.
 *
 * Registers AI-powered development tools that enable:
 * - Code scaffolding (controllers, models, views, jobs, migrations)
 * - Framework documentation access
 * - Project structure exploration
 * - Guided learning prompts
 */
class McpAssistantServiceProvider extends ServiceProvider
{
    /**
     * @return array<string, class-string>
     */
    public function providers(): array
    {
        return [
            // Scaffolding Tools
            MakeControllerTool::class => MakeControllerTool::class,
            MakeModelTool::class => MakeModelTool::class,
            MakeViewTool::class => MakeViewTool::class,
            MakeJobTool::class => MakeJobTool::class,
            MakeMigrationTool::class => MakeMigrationTool::class,
            MakeCommandTool::class => MakeCommandTool::class,

            // Resources
            ProjectStructureResource::class => ProjectStructureResource::class,
            FrameworkDocsResource::class => FrameworkDocsResource::class,

            // Prompts
            LearnLarafonyPrompt::class => LearnLarafonyPrompt::class,
            DebugHelperPrompt::class => DebugHelperPrompt::class,
        ];
    }

    public function boot(ContainerContract $container): void
    {
        parent::boot($container);
    }
}
