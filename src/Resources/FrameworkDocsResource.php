<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Resources;

use Larafony\Docs\DocsProvider;
use Mcp\Server\Capability\Attribute\McpResource;

/**
 * MCP resource exposing framework documentation.
 *
 * Reads documentation from larafony/docs package (single source of truth).
 */
class FrameworkDocsResource
{
    // ============================================================
    // Getting Started
    // ============================================================

    #[McpResource(
        uri: 'docs://getting-started',
        name: 'getting-started-docs',
        description: 'Introduction to Larafony framework',
        mimeType: 'text/markdown',
    )]
    public function gettingStarted(): string
    {
        return $this->loadDoc('getting-started/index.md');
    }

    #[McpResource(
        uri: 'docs://bootstrap',
        name: 'bootstrap-docs',
        description: 'How to bootstrap a Larafony application',
        mimeType: 'text/markdown',
    )]
    public function bootstrap(): string
    {
        return $this->loadDoc('getting-started/bootstrap.md');
    }

    #[McpResource(
        uri: 'docs://structure',
        name: 'structure-docs',
        description: 'Larafony project directory structure',
        mimeType: 'text/markdown',
    )]
    public function structure(): string
    {
        return $this->loadDoc('getting-started/structure.md');
    }

    // ============================================================
    // HTTP Layer
    // ============================================================

    #[McpResource(
        uri: 'docs://controllers',
        name: 'controllers-docs',
        description: 'How to create controllers and define routes in Larafony',
        mimeType: 'text/markdown',
    )]
    public function controllers(): string
    {
        return $this->loadDoc('http/controllers.md');
    }

    #[McpResource(
        uri: 'docs://middleware',
        name: 'middleware-docs',
        description: 'How to create PSR-15 middleware in Larafony',
        mimeType: 'text/markdown',
    )]
    public function middleware(): string
    {
        return $this->loadDoc('http/middleware.md');
    }

    #[McpResource(
        uri: 'docs://http-client',
        name: 'http-client-docs',
        description: 'How to make HTTP requests with PSR-18 client',
        mimeType: 'text/markdown',
    )]
    public function httpClient(): string
    {
        return $this->loadDoc('http/http-client.md');
    }

    // ============================================================
    // Views
    // ============================================================

    #[McpResource(
        uri: 'docs://views',
        name: 'views-docs',
        description: 'How to create Blade views in Larafony',
        mimeType: 'text/markdown',
    )]
    public function views(): string
    {
        return $this->loadDoc('views/views.md');
    }

    #[McpResource(
        uri: 'docs://validation',
        name: 'validation-docs',
        description: 'How to validate data with DTOs in Larafony',
        mimeType: 'text/markdown',
    )]
    public function validation(): string
    {
        return $this->loadDoc('views/validation.md');
    }

    #[McpResource(
        uri: 'docs://inertia',
        name: 'inertia-docs',
        description: 'How to build SPAs with Inertia.js and Vue in Larafony',
        mimeType: 'text/markdown',
    )]
    public function inertia(): string
    {
        return $this->loadDoc('views/inertia.md');
    }

    // ============================================================
    // Database
    // ============================================================

    #[McpResource(
        uri: 'docs://models',
        name: 'models-docs',
        description: 'How to create ORM models in Larafony',
        mimeType: 'text/markdown',
    )]
    public function models(): string
    {
        return $this->loadDoc('database/models.md');
    }

    #[McpResource(
        uri: 'docs://query-builder',
        name: 'query-builder-docs',
        description: 'How to build database queries in Larafony',
        mimeType: 'text/markdown',
    )]
    public function queryBuilder(): string
    {
        return $this->loadDoc('database/query-builder.md');
    }

    #[McpResource(
        uri: 'docs://schema-builder',
        name: 'schema-builder-docs',
        description: 'How to create database migrations in Larafony',
        mimeType: 'text/markdown',
    )]
    public function schemaBuilder(): string
    {
        return $this->loadDoc('database/schema-builder.md');
    }

    // ============================================================
    // Architecture
    // ============================================================

    #[McpResource(
        uri: 'docs://container',
        name: 'container-docs',
        description: 'How to use PSR-11 dependency injection container',
        mimeType: 'text/markdown',
    )]
    public function container(): string
    {
        return $this->loadDoc('architecture/container.md');
    }

    #[McpResource(
        uri: 'docs://config',
        name: 'config-docs',
        description: 'How to manage application configuration',
        mimeType: 'text/markdown',
    )]
    public function config(): string
    {
        return $this->loadDoc('architecture/config.md');
    }

    #[McpResource(
        uri: 'docs://cache',
        name: 'cache-docs',
        description: 'How to use PSR-6 caching in Larafony',
        mimeType: 'text/markdown',
    )]
    public function cache(): string
    {
        return $this->loadDoc('architecture/cache.md');
    }

    #[McpResource(
        uri: 'docs://auth',
        name: 'auth-docs',
        description: 'How to use RBAC authorization in Larafony',
        mimeType: 'text/markdown',
    )]
    public function auth(): string
    {
        return $this->loadDoc('architecture/auth.md');
    }

    // ============================================================
    // Security
    // ============================================================

    #[McpResource(
        uri: 'docs://encryption',
        name: 'encryption-docs',
        description: 'How to encrypt and decrypt data in Larafony',
        mimeType: 'text/markdown',
    )]
    public function encryption(): string
    {
        return $this->loadDoc('security/encryption.md');
    }

    #[McpResource(
        uri: 'docs://session',
        name: 'session-docs',
        description: 'How to manage sessions and cookies',
        mimeType: 'text/markdown',
    )]
    public function session(): string
    {
        return $this->loadDoc('security/session-cookies.md');
    }

    // ============================================================
    // Utilities
    // ============================================================

    #[McpResource(
        uri: 'docs://events',
        name: 'events-docs',
        description: 'How to use PSR-14 event system in Larafony',
        mimeType: 'text/markdown',
    )]
    public function events(): string
    {
        return $this->loadDoc('utilities/events.md');
    }

    #[McpResource(
        uri: 'docs://logging',
        name: 'logging-docs',
        description: 'How to use PSR-3 logging in Larafony',
        mimeType: 'text/markdown',
    )]
    public function logging(): string
    {
        return $this->loadDoc('utilities/logging.md');
    }

    #[McpResource(
        uri: 'docs://instant',
        name: 'instant-docs',
        description: 'Instant value object for immutable date/time with rich API',
        mimeType: 'text/markdown',
    )]
    public function instant(): string
    {
        return $this->loadDoc('utilities/instant.md');
    }

    // ============================================================
    // Async
    // ============================================================

    #[McpResource(
        uri: 'docs://queue',
        name: 'queue-docs',
        description: 'How to use background jobs and queues in Larafony',
        mimeType: 'text/markdown',
    )]
    public function queue(): string
    {
        return $this->loadDoc('async/queue-jobs.md');
    }

    #[McpResource(
        uri: 'docs://websockets',
        name: 'websockets-docs',
        description: 'How to use real-time communication in Larafony',
        mimeType: 'text/markdown',
    )]
    public function websockets(): string
    {
        return $this->loadDoc('async/websockets.md');
    }

    // ============================================================
    // Communication
    // ============================================================

    #[McpResource(
        uri: 'docs://mail',
        name: 'mail-docs',
        description: 'How to send emails in Larafony',
        mimeType: 'text/markdown',
    )]
    public function mail(): string
    {
        return $this->loadDoc('communication/mail.md');
    }

    // ============================================================
    // Debugging
    // ============================================================

    #[McpResource(
        uri: 'docs://error-handling',
        name: 'error-handling-docs',
        description: 'How to handle errors and exceptions in web apps',
        mimeType: 'text/markdown',
    )]
    public function errorHandling(): string
    {
        return $this->loadDoc('debugging/error-handling-web.md');
    }

    #[McpResource(
        uri: 'docs://console-debugging',
        name: 'console-debugging-docs',
        description: 'How to debug console commands',
        mimeType: 'text/markdown',
    )]
    public function consoleDebugging(): string
    {
        return $this->loadDoc('debugging/console-debugging.md');
    }

    #[McpResource(
        uri: 'docs://debugbar',
        name: 'debugbar-docs',
        description: 'How to use PHP Debug Bar in Larafony',
        mimeType: 'text/markdown',
    )]
    public function debugbar(): string
    {
        return $this->loadDoc('debugging/debugbar.md');
    }

    // ============================================================
    // Bridges (Third-party Integrations)
    // ============================================================

    #[McpResource(
        uri: 'docs://bridges',
        name: 'bridges-docs',
        description: 'Overview of third-party library integrations',
        mimeType: 'text/markdown',
    )]
    public function bridges(): string
    {
        return $this->loadDoc('bridges/overview.md');
    }

    #[McpResource(
        uri: 'docs://bridge-carbon',
        name: 'bridge-carbon-docs',
        description: 'How to use Carbon for date/time handling',
        mimeType: 'text/markdown',
    )]
    public function bridgeCarbon(): string
    {
        return $this->loadDoc('bridges/carbon.md');
    }

    #[McpResource(
        uri: 'docs://bridge-flysystem',
        name: 'bridge-flysystem-docs',
        description: 'How to use Flysystem for file storage',
        mimeType: 'text/markdown',
    )]
    public function bridgeFlysystem(): string
    {
        return $this->loadDoc('bridges/flysystem.md');
    }

    #[McpResource(
        uri: 'docs://bridge-guzzle',
        name: 'bridge-guzzle-docs',
        description: 'How to use Guzzle HTTP client',
        mimeType: 'text/markdown',
    )]
    public function bridgeGuzzle(): string
    {
        return $this->loadDoc('bridges/guzzle.md');
    }

    #[McpResource(
        uri: 'docs://bridge-monolog',
        name: 'bridge-monolog-docs',
        description: 'How to use Monolog for advanced logging',
        mimeType: 'text/markdown',
    )]
    public function bridgeMonolog(): string
    {
        return $this->loadDoc('bridges/monolog.md');
    }

    #[McpResource(
        uri: 'docs://bridge-phpdotenv',
        name: 'bridge-phpdotenv-docs',
        description: 'How to use PHP dotenv for environment variables',
        mimeType: 'text/markdown',
    )]
    public function bridgePhpdotenv(): string
    {
        return $this->loadDoc('bridges/phpdotenv.md');
    }

    #[McpResource(
        uri: 'docs://bridge-symfony-mailer',
        name: 'bridge-symfony-mailer-docs',
        description: 'How to use Symfony Mailer for emails',
        mimeType: 'text/markdown',
    )]
    public function bridgeSymfonyMailer(): string
    {
        return $this->loadDoc('bridges/symfony-mailer.md');
    }

    #[McpResource(
        uri: 'docs://bridge-twig',
        name: 'bridge-twig-docs',
        description: 'How to use Twig templating engine',
        mimeType: 'text/markdown',
    )]
    public function bridgeTwig(): string
    {
        return $this->loadDoc('bridges/twig.md');
    }

    #[McpResource(
        uri: 'docs://bridge-smarty',
        name: 'bridge-smarty-docs',
        description: 'How to use Smarty templating engine',
        mimeType: 'text/markdown',
    )]
    public function bridgeSmarty(): string
    {
        return $this->loadDoc('bridges/smarty.md');
    }

    #[McpResource(
        uri: 'docs://bridge-debugbar',
        name: 'bridge-debugbar-docs',
        description: 'How to integrate PHP Debug Bar',
        mimeType: 'text/markdown',
    )]
    public function bridgeDebugbar(): string
    {
        return $this->loadDoc('bridges/debugbar.md');
    }

    /**
     * Load documentation from markdown file using DocsProvider.
     *
     * @return string The markdown content (will be wrapped by MCP SDK)
     */
    private function loadDoc(string $path): string
    {
        $content = DocsProvider::readContent($path);

        if ($content === null) {
            return "# Documentation Not Found\n\nThe requested documentation file `{$path}` was not found.";
        }

        return $content;
    }
}
