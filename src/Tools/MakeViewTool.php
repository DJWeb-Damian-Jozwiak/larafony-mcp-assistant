<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tools;

use Larafony\Framework\Web\Config;
use Mcp\Server\Capability\Attribute\McpTool;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\TextContent;

/**
 * MCP tool for generating Blade view files using component-based architecture.
 */
class MakeViewTool
{
    #[McpTool(
        name: 'make_view',
        description: 'Generate a new Blade view using component-based layout (x-Layout)',
    )]
    public function make(
        #[Schema(description: 'View name using slash notation (e.g., users/index, admin/dashboard)', type: 'string')]
        string $name,
        #[Schema(description: 'Page title', type: 'string')]
        ?string $title = null,
        #[Schema(description: 'Layout component to use (e.g., Layout, AdminLayout)', type: 'string')]
        string $layout = 'Layout',
    ): TextContent {
        $basePath = Config::get('app.base_path', getcwd());
        $viewsPath = Config::get('view.paths.0', 'resources/views');

        $path = $basePath . '/' . $viewsPath . '/' . $name . '.blade.php';
        $directory = dirname($path);

        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return new TextContent("Error: Cannot create directory {$directory}");
        }

        if (file_exists($path)) {
            return new TextContent("Error: View already exists at {$path}");
        }

        $pageTitle = $title ?? ucwords(str_replace(['/', '-', '_'], ' ', basename($name)));
        $content = $this->generateContent($layout, $pageTitle);
        file_put_contents($path, $content);

        $message = "View '{$name}' created successfully!\n\n";
        $message .= "File: {$path}\n\n";
        $message .= "Usage in controller:\n";
        $message .= "return Response::view('{$name}', ['data' => \$data]);\n\n";
        $message .= "Component-based Blade syntax:\n";
        $message .= "- <x-Layout> - Use layout component\n";
        $message .= "- <x-Button /> - Use button component\n";
        $message .= "- {{ \$variable }} - Echo escaped\n";
        $message .= "- @if/@foreach - Control structures\n";

        return new TextContent($message);
    }

    private function generateContent(string $layout, string $title): string
    {
        return <<<BLADE
<x-{$layout} title="{$title}">
    <h1>{$title}</h1>

    {{-- Your content here --}}
</x-{$layout}>
BLADE;
    }
}
