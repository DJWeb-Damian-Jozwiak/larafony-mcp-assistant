<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests;

use Larafony\McpAssistant\McpAssistantServiceProvider;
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
use PHPUnit\Framework\TestCase;

class McpAssistantServiceProviderTest extends TestCase
{
    public function testProvidesAllTools(): void
    {
        $provider = new McpAssistantServiceProvider();
        $providers = $provider->providers();

        $this->assertArrayHasKey(MakeControllerTool::class, $providers);
        $this->assertArrayHasKey(MakeModelTool::class, $providers);
        $this->assertArrayHasKey(MakeViewTool::class, $providers);
        $this->assertArrayHasKey(MakeJobTool::class, $providers);
        $this->assertArrayHasKey(MakeMigrationTool::class, $providers);
        $this->assertArrayHasKey(MakeCommandTool::class, $providers);
    }

    public function testProvidesAllResources(): void
    {
        $provider = new McpAssistantServiceProvider();
        $providers = $provider->providers();

        $this->assertArrayHasKey(ProjectStructureResource::class, $providers);
        $this->assertArrayHasKey(FrameworkDocsResource::class, $providers);
    }

    public function testProvidesAllPrompts(): void
    {
        $provider = new McpAssistantServiceProvider();
        $providers = $provider->providers();

        $this->assertArrayHasKey(LearnLarafonyPrompt::class, $providers);
        $this->assertArrayHasKey(DebugHelperPrompt::class, $providers);
    }

    public function testProvidersReturnSameClassAsKey(): void
    {
        $provider = new McpAssistantServiceProvider();
        $providers = $provider->providers();

        foreach ($providers as $key => $value) {
            $this->assertEquals($key, $value, "Provider key should equal value for {$key}");
        }
    }
}
