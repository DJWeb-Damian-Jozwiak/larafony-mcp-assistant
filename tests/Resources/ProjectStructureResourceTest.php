<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Resources;

use Larafony\Framework\Web\Config;
use Larafony\McpAssistant\Resources\ProjectStructureResource;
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

        $this->assertIsString($result);
        $this->assertStringContainsString('Larafony Project Structure', $result);
        $this->assertStringContainsString('bin/', $result);
        $this->assertStringContainsString('bootstrap/', $result);
        $this->assertStringContainsString('src/', $result);
        $this->assertStringContainsString('resources/', $result);
        $this->assertStringContainsString('#[Route', $result);
    }

    public function testControllersReturnsEmptyWhenNoDirectory(): void
    {
        $result = $this->resource->controllers();

        $this->assertIsString($result);
        $this->assertStringContainsString('No Controllers directory', $result);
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

        $this->assertStringContainsString('UserController', $result);
        $this->assertStringContainsString('GET /users', $result);
        $this->assertStringContainsString('GET /users/{id}', $result);
    }

    public function testModelsReturnsEmptyWhenNoDirectory(): void
    {
        $result = $this->resource->models();

        $this->assertIsString($result);
        $this->assertStringContainsString('No Models directory', $result);
    }

    public function testModelsListsModelFiles(): void
    {
        $modelsPath = $this->tempDir . '/src/Models';
        mkdir($modelsPath, 0755, true);

        file_put_contents($modelsPath . '/User.php', '<?php class User {}');
        file_put_contents($modelsPath . '/Post.php', '<?php class Post {}');

        $result = $this->resource->models();

        $this->assertStringContainsString('User', $result);
        $this->assertStringContainsString('Post', $result);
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
