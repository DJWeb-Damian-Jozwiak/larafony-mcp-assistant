<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Resources;

use Larafony\Framework\Web\Config;
use Mcp\Server\Capability\Attribute\McpResource;

/**
 * MCP resource exposing project structure information.
 *
 * Helps AI assistants understand the application layout and conventions.
 */
class ProjectStructureResource
{
    #[McpResource(
        uri: 'project://structure',
        name: 'project-structure',
        description: 'Overview of the Larafony project directory structure',
        mimeType: 'text/plain',
    )]
    public function structure(): string
    {
        $basePath = Config::get('app.base_path', getcwd());

        $structure = <<<TEXT
Larafony Project Structure
==========================

{$basePath}/
├── bin/
│   └── larafony              # CLI entry point
├── bootstrap/
│   ├── app.php               # Web bootstrap (service providers, middlewares)
│   └── console.php           # Console bootstrap
├── config/
│   ├── app.php               # Application configuration
│   ├── database.php          # Database connections
│   ├── cache.php             # Cache configuration
│   ├── mcp.php               # MCP server configuration
│   └── ...                   # Other config files
├── public/
│   └── index.php             # Web entry point
├── resources/
│   └── views/                # Blade templates
│       └── components/       # Blade components (<x-Layout>)
├── src/
│   ├── Controllers/          # HTTP controllers with #[Route] attributes
│   ├── Models/               # Eloquent models
│   ├── Jobs/                 # Queue jobs
│   ├── DTOs/                 # Data Transfer Objects
│   ├── Middleware/           # HTTP middleware
│   ├── Providers/            # Service providers
│   ├── Listeners/            # Event listeners
│   └── Console/              # Console commands
├── tests/
│   └── ...                   # PHPUnit tests
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
└── storage/
    ├── logs/                 # Application logs
    └── cache/                # File cache storage

Key Conventions:
- Routes are defined via #[Route('/path', 'METHOD')] attributes on controllers
- Controllers extend Larafony\Framework\Web\Controller
- Views use component-based layouts: <x-Layout>...</x-Layout>
- Models extend Larafony\Framework\Database\Base\Model
TEXT;

        return $structure;
    }

    #[McpResource(
        uri: 'project://controllers',
        name: 'project-controllers',
        description: 'List of controllers with their route attributes',
        mimeType: 'text/plain',
    )]
    public function controllers(): string
    {
        $basePath = Config::get('app.base_path', getcwd());
        $srcPath = Config::get('app.src_path', 'src');
        $controllersPath = $basePath . '/' . $srcPath . '/Controllers';

        if (!is_dir($controllersPath)) {
            return "No Controllers directory found at {$controllersPath}";
        }

        $output = "Application Controllers\n=======================\n\n";
        $output .= "Routes are defined via #[Route] attributes:\n\n";

        $this->scanControllers($controllersPath, $output);

        return $output;
    }

    private function scanControllers(string $path, string &$output, string $prefix = ''): void
    {
        $items = scandir($path);

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $fullPath = $path . '/' . $item;

            if (is_dir($fullPath)) {
                $this->scanControllers($fullPath, $output, $prefix . $item . '/');
            } elseif (str_ends_with($item, '.php')) {
                $className = $prefix . basename($item, '.php');
                $output .= "- {$className}\n";

                $content = (string) file_get_contents($fullPath);
                if (preg_match_all('/#\[Route\([\'"]([^\'"]+)[\'"],\s*[\'"]([^\'"]+)[\'"]\)]/', $content, $matches)) {
                    foreach ($matches[0] as $i => $match) {
                        $output .= "    {$matches[2][$i]} {$matches[1][$i]}\n";
                    }
                }
            }
        }
    }

    #[McpResource(
        uri: 'project://models',
        name: 'project-models',
        description: 'List of Eloquent models in the application',
        mimeType: 'text/plain',
    )]
    public function models(): string
    {
        $basePath = Config::get('app.base_path', getcwd());
        $srcPath = Config::get('app.src_path', 'src');
        $modelsPath = $basePath . '/' . $srcPath . '/Models';

        if (!is_dir($modelsPath)) {
            return "No Models directory found at {$modelsPath}";
        }

        $output = "Application Models\n==================\n\n";

        $files = glob($modelsPath . '/*.php') ?: [];
        foreach ($files as $file) {
            $className = basename($file, '.php');
            $output .= "- {$className}\n";
        }

        if (empty($files)) {
            $output .= "No models found. Create one with: make_model\n";
        }

        return $output;
    }
}
