<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Resources;

use Larafony\Framework\Web\Config;
use Larafony\McpAssistant\Resources\ProjectStructureResource;
use Mcp\Schema\Content\TextContent;
use PHPUnit\Framework\TestCase;

class ProjectStructureResourceTest extends TestCase
{
    private string $tempDir;
    private ProjectStructureResource $resource;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/mcp-project-test-' . uniqid();
        mkdir($this->tempDir, 0755, true);

        Config::set('app.base_path', $this->tempDir);
        Config::set('app.src_path', 'src');

        $this->resource = new ProjectStructureResource();
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tempDir);
    }

    public function testStructureReturnsProjectOverview(): void
    {
        $result = $this->resource->structure();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('Larafony Project Structure', $result->text);
        $this->assertStringContainsString('bin/', $result->text);
        $this->assertStringContainsString('bootstrap/', $result->text);
        $this->assertStringContainsString('src/', $result->text);
        $this->assertStringContainsString('resources/', $result->text);
        $this->assertStringContainsString('#[Route', $result->text);
    }

    public function testControllersReturnsEmptyWhenNoDirectory(): void
    {
        $result = $this->resource->controllers();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('No Controllers directory', $result->text);
    }

    public function testControllersListsControllersWithRoutes(): void
    {
        $controllersPath = $this->tempDir . '/src/Controllers';
        mkdir($controllersPath, 0755, true);

        $controllerContent = <<<'PHP'
<?php
namespace App\Controllers;

class UserController
{
    #[Route('/users', 'GET')]
    public function index() {}

    #[Route('/users/{id}', 'GET')]
    public function show() {}
}
PHP;
        file_put_contents($controllersPath . '/UserController.php', $controllerContent);

        $result = $this->resource->controllers();

        $this->assertStringContainsString('UserController', $result->text);
        $this->assertStringContainsString('GET /users', $result->text);
        $this->assertStringContainsString('GET /users/{id}', $result->text);
    }

    public function testModelsReturnsEmptyWhenNoDirectory(): void
    {
        $result = $this->resource->models();

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString('No Models directory', $result->text);
    }

    public function testModelsListsModelFiles(): void
    {
        $modelsPath = $this->tempDir . '/src/Models';
        mkdir($modelsPath, 0755, true);

        file_put_contents($modelsPath . '/User.php', '<?php class User {}');
        file_put_contents($modelsPath . '/Post.php', '<?php class Post {}');

        $result = $this->resource->models();

        $this->assertStringContainsString('User', $result->text);
        $this->assertStringContainsString('Post', $result->text);
    }

    private function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }
}
