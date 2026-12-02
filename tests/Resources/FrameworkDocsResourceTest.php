<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Resources;

use Larafony\McpAssistant\Resources\FrameworkDocsResource;
use Mcp\Server\Capability\Attribute\McpResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class FrameworkDocsResourceTest extends TestCase
{
    private FrameworkDocsResource $resource;

    protected function setUp(): void
    {
        $this->resource = new FrameworkDocsResource();
    }

    /**
     * Every resource reads its page from larafony/docs - a missing page means the two packages drifted apart.
     */
    #[DataProvider('resourceMethods')]
    public function testEveryResourceLoadsAnExistingDocument(string $method): void
    {
        $result = $this->resource->{$method}();

        $this->assertStringStartsWith('#', $result);
        $this->assertStringNotContainsString('Documentation Not Found', $result);
    }

    public function testModelsDocumentation(): void
    {
        $result = $this->resource->models();

        $this->assertStringContainsString('# Models & Relationships', $result);
        $this->assertStringContainsString('property hooks', $result);
        $this->assertStringContainsString('#[BelongsTo', $result);
        $this->assertStringContainsString('#[HasMany', $result);
    }

    public function testControllersDocumentation(): void
    {
        $result = $this->resource->controllers();

        $this->assertStringContainsString('#[Route', $result);
        $this->assertStringContainsString('Controller', $result);
    }

    public function testViewsDocumentation(): void
    {
        $result = $this->resource->views();

        $this->assertStringContainsString('Blade', $result);
        $this->assertStringContainsString('foreach', $result);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function resourceMethods(): iterable
    {
        foreach (new \ReflectionClass(FrameworkDocsResource::class)->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->getAttributes(McpResource::class) !== []) {
                yield $method->getName() => [$method->getName()];
            }
        }
    }
}
