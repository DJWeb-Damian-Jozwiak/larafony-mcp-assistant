<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Prompts;

use Larafony\McpAssistant\Prompts\DebugHelperPrompt;
use Mcp\Schema\Content\PromptMessage;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\Role;
use PHPUnit\Framework\TestCase;

class DebugHelperPromptTest extends TestCase
{
    private DebugHelperPrompt $prompt;

    protected function setUp(): void
    {
        $this->prompt = new DebugHelperPrompt();
    }

    public function testDebugErrorReturnsPromptMessages(): void
    {
        $result = $this->prompt->debugError('Class not found');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
        $this->assertEquals(Role::User, $result[0]->role);
    }

    public function testDebugErrorIncludesErrorMessage(): void
    {
        $result = $this->prompt->debugError('Undefined variable $user');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Undefined variable $user', $content);
        $this->assertStringContainsString('Larafony', $content);
    }

    public function testDebugErrorIncludesFileContext(): void
    {
        $result = $this->prompt->debugError('Error message', 'src/Controllers/UserController.php');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('src/Controllers/UserController.php', $content);
    }

    public function testDebugErrorIncludesLarafonySpecificIssues(): void
    {
        $result = $this->prompt->debugError('Some error');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Route attribute', $content);
        $this->assertStringContainsString('Model relationship', $content);
        $this->assertStringContainsString('Container binding', $content);
    }

    public function testDebugRouteReturnsPromptMessages(): void
    {
        $result = $this->prompt->debugRoute('/users');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
    }

    public function testDebugRouteIncludesPathAndMethod(): void
    {
        $result = $this->prompt->debugRoute('/api/posts', 'POST');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('/api/posts', $content);
        $this->assertStringContainsString('POST', $content);
    }

    public function testDebugRouteIncludesExpected(): void
    {
        $result = $this->prompt->debugRoute('/users', 'GET', 'Should return user list');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Should return user list', $content);
    }

    public function testDebugRouteIncludesLarafonyRouteInfo(): void
    {
        $result = $this->prompt->debugRoute('/test');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('#[Route]', $content);
        $this->assertStringContainsString('controller', $content);
    }

    public function testDebugModelReturnsPromptMessages(): void
    {
        $result = $this->prompt->debugModel('User', 'Relationship not loading');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
    }

    public function testDebugModelIncludesModelAndIssue(): void
    {
        $result = $this->prompt->debugModel('Post', 'Cannot save to database');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Post', $content);
        $this->assertStringContainsString('Cannot save to database', $content);
    }

    public function testDebugModelIncludesLarafonyModelInfo(): void
    {
        $result = $this->prompt->debugModel('Comment', 'Issue');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('property hooks', $content);
        $this->assertStringContainsString('#[BelongsTo]', $content);
        $this->assertStringContainsString('#[HasMany]', $content);
        $this->assertStringContainsString('#[CastUsing]', $content);
    }

    public function testDebugViewReturnsPromptMessages(): void
    {
        $result = $this->prompt->debugView('users/index', 'Not rendering');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
    }

    public function testDebugViewIncludesViewAndIssue(): void
    {
        $result = $this->prompt->debugView('dashboard', 'Blank page');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('dashboard', $content);
        $this->assertStringContainsString('Blank page', $content);
    }

    public function testDebugViewIncludesLarafonyViewInfo(): void
    {
        $result = $this->prompt->debugView('test', 'Issue');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('<x-Layout>', $content);
        $this->assertStringContainsString('$slot', $content);
        $this->assertStringContainsString('component', $content);
    }
}
