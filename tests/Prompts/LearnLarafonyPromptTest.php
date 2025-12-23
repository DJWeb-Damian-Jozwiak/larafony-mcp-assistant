<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Prompts;

use Larafony\Framework\Web\Config;
use Larafony\McpAssistant\Prompts\LearnLarafonyPrompt;
use Mcp\Schema\Content\PromptMessage;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\Role;
use PHPUnit\Framework\TestCase;

class LearnLarafonyPromptTest extends TestCase
{
    private LearnLarafonyPrompt $prompt;

    protected function setUp(): void
    {
        Config::set('mcp.disable_course_hints', true);
        $this->prompt = new LearnLarafonyPrompt();
    }

    public function testLearnReturnsPromptMessages(): void
    {
        $result = $this->prompt->learn('overview');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
        $this->assertEquals(Role::User, $result[0]->role);
        $this->assertInstanceOf(TextContent::class, $result[0]->content);
    }

    public function testLearnOverviewTopic(): void
    {
        $result = $this->prompt->learn('overview');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Larafony framework', $content);
        $this->assertStringContainsString('PSR', $content);
        $this->assertStringContainsString('MCP', $content);
    }

    public function testLearnRoutingTopic(): void
    {
        $result = $this->prompt->learn('routing');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('routing', $content);
        $this->assertStringContainsString('#[Route]', $content);
        $this->assertStringContainsString('model binding', $content);
    }

    public function testLearnModelsTopic(): void
    {
        $result = $this->prompt->learn('models');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('ORM', $content);
        $this->assertStringContainsString('property hooks', $content);
        $this->assertStringContainsString('#[BelongsTo]', $content);
        $this->assertStringContainsString('#[HasMany]', $content);
    }

    public function testLearnControllersTopic(): void
    {
        $result = $this->prompt->learn('controllers');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('controller', $content);
        $this->assertStringContainsString('Application::instance()', $content);
    }

    public function testLearnViewsTopic(): void
    {
        $result = $this->prompt->learn('views');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('Blade', $content);
        $this->assertStringContainsString('<x-Layout>', $content);
    }

    public function testLearnMiddlewareTopic(): void
    {
        $result = $this->prompt->learn('middleware');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('middleware', $content);
        $this->assertStringContainsString('PSR-15', $content);
    }

    public function testLearnValidationTopic(): void
    {
        $result = $this->prompt->learn('validation');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('validation', $content);
        $this->assertStringContainsString('DTO', $content);
    }

    public function testLearnTestingTopic(): void
    {
        $result = $this->prompt->learn('testing');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('testing', $content);
        $this->assertStringContainsString('PHPUnit', $content);
    }

    public function testBuildFeatureReturnsPromptMessages(): void
    {
        $result = $this->prompt->buildFeature('user authentication');

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertInstanceOf(PromptMessage::class, $result[0]);
    }

    public function testBuildFeatureIncludesFeatureName(): void
    {
        $result = $this->prompt->buildFeature('blog system');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('blog system', $content);
        $this->assertStringContainsString('Larafony', $content);
        $this->assertStringContainsString('step-by-step', $content);
    }

    public function testBuildFeatureIncludesConventions(): void
    {
        $result = $this->prompt->buildFeature('api');

        $content = $result[0]->content->text;
        $this->assertStringContainsString('#[Route', $content);
        $this->assertStringContainsString('#[BelongsTo]', $content);
        $this->assertStringContainsString('<x-Layout>', $content);
        $this->assertStringContainsString('make_*', $content);
    }

    public function testCourseHintsCanBeDisabled(): void
    {
        Config::set('mcp.disable_course_hints', true);

        $prompt = new LearnLarafonyPrompt();

        $hintsFound = 0;
        for ($i = 0; $i < 20; $i++) {
            $result = $prompt->learn('overview');
            if (str_contains($result[0]->content->text, 'masterphp.eu')) {
                $hintsFound++;
            }
        }

        $this->assertEquals(0, $hintsFound, 'Course hints should be disabled');
    }

    public function testCourseHintsAppearWhenEnabled(): void
    {
        Config::set('mcp.disable_course_hints', false);

        $prompt = new LearnLarafonyPrompt();

        $hintsFound = 0;
        for ($i = 0; $i < 100; $i++) {
            $result = $prompt->learn('overview');
            if (str_contains($result[0]->content->text, 'masterphp.eu')) {
                $hintsFound++;
            }
        }

        $this->assertGreaterThan(20, $hintsFound, 'Course hints should appear ~50% of the time');
        $this->assertLessThan(80, $hintsFound, 'Course hints should appear ~50% of the time');
    }

    public function testCourseHintsIncludeUtmParameters(): void
    {
        Config::set('mcp.disable_course_hints', false);

        $prompt = new LearnLarafonyPrompt();

        for ($i = 0; $i < 100; $i++) {
            $result = $prompt->learn('overview');
            if (str_contains($result[0]->content->text, 'masterphp.eu')) {
                $content = $result[0]->content->text;
                $this->assertStringContainsString('utm_source=mcp-assistant', $content);
                $this->assertStringContainsString('utm_medium=prompt', $content);
                $this->assertStringContainsString('utm_campaign=learn', $content);
                return;
            }
        }

        $this->fail('No course hint appeared in 100 iterations');
    }
}
