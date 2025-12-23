<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Resources;

use Larafony\McpAssistant\Resources\FrameworkDocsResource;
use Mcp\Schema\Content\TextContent;
use PHPUnit\Framework\TestCase;

class FrameworkDocsResourceTest extends TestCase
{
    private FrameworkDocsResource $resource;

    protected function setUp(): void
    {
        $this->resource = new FrameworkDocsResource();
    }

    public function testRoutingDocumentation(): void
    {
        $result = $this->resource->routing();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('# Larafony Routing', $result->text);
        $this->assertStringContainsString('#[Route', $result->text);
        $this->assertStringContainsString('Route Model Binding', $result->text);
        $this->assertStringContainsString('#[Middleware', $result->text);
    }

    public function testModelsDocumentation(): void
    {
        $result = $this->resource->models();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('# Larafony ORM Models', $result->text);
        $this->assertStringContainsString('property hooks', $result->text);
        $this->assertStringContainsString('#[BelongsTo', $result->text);
        $this->assertStringContainsString('#[HasMany', $result->text);
        $this->assertStringContainsString('#[BelongsToMany', $result->text);
        $this->assertStringContainsString('#[CastUsing', $result->text);
    }

    public function testViewsDocumentation(): void
    {
        $result = $this->resource->views();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('Larafony Views', $result->text);
        $this->assertStringContainsString('x-Layout', $result->text);
        $this->assertStringContainsString('slot', $result->text);
        $this->assertStringContainsString('foreach', $result->text);
    }

    public function testControllersDocumentation(): void
    {
        $result = $this->resource->controllers();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('# Larafony Controllers', $result->text);
        $this->assertStringContainsString('Application::instance()', $result->text);
        $this->assertStringContainsString('$this->view(', $result->text);
        $this->assertStringContainsString('CRUD Controller', $result->text);
    }
}
