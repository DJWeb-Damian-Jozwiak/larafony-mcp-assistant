<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Tools;

use Larafony\Framework\Web\Config;
use Larafony\McpAssistant\Tools\MakeViewTool;
use Mcp\Schema\Content\TextContent;
use PHPUnit\Framework\TestCase;

class MakeViewToolTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/mcp-assistant-test-' . uniqid();
        mkdir($this->tempDir . '/resources/views', 0755, true);
        $this->setConfig();
    }

    protected function tearDown(): void
    {
        $this->removeDirectory($this->tempDir);
    }

    public function testCreatesViewWithComponentLayout(): void
    {
        $tool = new MakeViewTool();
        $result = $tool->make('dashboard', 'Dashboard');

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString("View 'dashboard' created successfully", $result->text);

        $viewPath = $this->tempDir . '/resources/views/dashboard.blade.php';
        $this->assertFileExists($viewPath);

        $content = file_get_contents($viewPath);
        $this->assertStringContainsString('<x-Layout title="Dashboard">', $content);
        $this->assertStringContainsString('<h1>Dashboard</h1>', $content);
        $this->assertStringContainsString('</x-Layout>', $content);
    }

    public function testCreatesNestedView(): void
    {
        $tool = new MakeViewTool();
        $result = $tool->make('admin/users/index', 'User List');

        $viewPath = $this->tempDir . '/resources/views/admin/users/index.blade.php';
        $this->assertFileExists($viewPath);

        $content = file_get_contents($viewPath);
        $this->assertStringContainsString('<h1>User List</h1>', $content);
    }

    public function testUsesCustomLayout(): void
    {
        $tool = new MakeViewTool();
        $result = $tool->make('admin/dashboard', 'Admin', 'AdminLayout');

        $viewPath = $this->tempDir . '/resources/views/admin/dashboard.blade.php';
        $content = file_get_contents($viewPath);

        $this->assertStringContainsString('<x-AdminLayout title="Admin">', $content);
        $this->assertStringContainsString('</x-AdminLayout>', $content);
    }

    public function testGeneratesTitleFromName(): void
    {
        $tool = new MakeViewTool();
        $result = $tool->make('user-profile');

        $viewPath = $this->tempDir . '/resources/views/user-profile.blade.php';
        $content = file_get_contents($viewPath);

        $this->assertStringContainsString('<h1>User Profile</h1>', $content);
    }

    public function testReturnsErrorIfViewExists(): void
    {
        $viewPath = $this->tempDir . '/resources/views/existing.blade.php';
        file_put_contents($viewPath, 'existing content');

        $tool = new MakeViewTool();
        $result = $tool->make('existing');

        $this->assertStringContainsString('Error:', $result->text);
        $this->assertStringContainsString('already exists', $result->text);
    }

    public function testIncludesUsageInstructions(): void
    {
        $tool = new MakeViewTool();
        $result = $tool->make('test');

        $this->assertStringContainsString('Usage in controller:', $result->text);
        $this->assertStringContainsString("Response::view('test'", $result->text);
        $this->assertStringContainsString('<x-Layout>', $result->text);
    }

    private function setConfig(): void
    {
        Config::set('app.base_path', $this->tempDir);
        Config::set('view.paths.0', 'resources/views');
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
