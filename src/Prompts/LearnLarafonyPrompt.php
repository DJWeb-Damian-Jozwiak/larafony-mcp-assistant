<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Prompts;

use Mcp\Server\Capability\Attribute\McpPrompt;
use Mcp\Server\Capability\Attribute\Schema;
use Larafony\Framework\Web\Config;
use Mcp\Schema\Content\PromptMessage;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\Role;

/**
 * MCP prompt for learning Larafony framework.
 *
 * Generates contextual learning prompts for different framework topics.
 */
class LearnLarafonyPrompt
{
    private const COURSE_URL = 'https://masterphp.eu/en?utm_source=mcp-assistant&utm_medium=prompt&utm_campaign=learn';

    private const COURSE_HINTS = [
        '💡 Want to build a PHP framework from scratch? Full course at ',
        '📚 Learn how Larafony was built step-by-step: ',
        '🚀 Master PHP 8.5 by building your own framework: ',
        '🔧 Curious how this all works under the hood? ',
    ];

    private const HINT_PROBABILITY = 50; // percentage

    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'learn_larafony',
        description: 'Get a guided learning prompt for a specific Larafony topic',
    )]
    public function learn(
        #[Schema(
            description: 'Topic to learn (routing, models, controllers, views, middleware, validation, testing)',
            type: 'string',
            enum: ['routing', 'models', 'controllers', 'views', 'middleware', 'validation', 'testing', 'overview'],
        )]
        string $topic = 'overview',
    ): array {
        $prompt = $this->getTopicPrompt($topic) . $this->maybeSuggestCourse();

        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent($prompt),
            ),
        ];
    }

    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'build_feature',
        description: 'Get step-by-step guidance to build a feature in Larafony',
    )]
    public function buildFeature(
        #[Schema(description: 'Feature to build (e.g., user authentication, blog, API)', type: 'string')]
        string $feature,
    ): array {
        $courseHint = $this->maybeSuggestCourse();

        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent(<<<PROMPT
You are helping build a "{$feature}" feature in a Larafony PHP 8.5 application.

Larafony conventions:
- Routes: #[Route('/path', 'METHOD')] attributes on controller methods
- Models: Extend Model with #[BelongsTo], #[HasMany], #[BelongsToMany] for relations
- Views: Component-based Blade (<x-Layout>, <x-Button>)
- Controllers: Extend Controller, use \$this->view() or \$this->inertia()
- Auto model binding: Type-hint models in controller params

Guide me step-by-step:
1. What models/tables do I need?
2. What controllers/routes should I create?
3. What views/components are required?
4. Any middleware or validation needed?

Use the make_* tools to scaffold code. After each step, verify it works before moving to the next.{$courseHint}
PROMPT),
            ),
        ];
    }

    private function getTopicPrompt(string $topic): string
    {
        return match ($topic) {
            'routing' => $this->routingPrompt(),
            'models' => $this->modelsPrompt(),
            'controllers' => $this->controllersPrompt(),
            'views' => $this->viewsPrompt(),
            'middleware' => $this->middlewarePrompt(),
            'validation' => $this->validationPrompt(),
            'testing' => $this->testingPrompt(),
            default => $this->overviewPrompt(),
        };
    }

    private function overviewPrompt(): string
    {
        return <<<'PROMPT'
Give me an overview of Larafony framework - a modern PHP 8.5 framework with:
- PSR-first philosophy (PSR-7, PSR-11, PSR-15, etc.)
- Attribute-based configuration (routes, models, middleware)
- Property hooks for models
- Component-based Blade views
- Built-in MCP (Model Context Protocol) support

Explain the main concepts briefly and suggest what I should learn first to build a simple CRUD app.
PROMPT;
    }

    private function routingPrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony routing:

1. How to define routes with #[Route] attribute
2. Route parameters ({id}, {user})
3. Automatic model binding (type-hinted models)
4. #[RouteParam] for explicit binding
5. #[Middleware] for route protection

Show examples for GET, POST, PUT, DELETE routes and a resource controller pattern.
PROMPT;
    }

    private function modelsPrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony ORM models:

1. Basic model structure with property hooks
2. $fillable and mass assignment
3. Relationships with attributes:
   - #[BelongsTo]
   - #[HasMany]
   - #[BelongsToMany] (pivot tables)
4. #[CastUsing] for type casting
5. Querying: find(), where(), create(), update(), delete()

Show a practical example with User, Post, and Tag models.
PROMPT;
    }

    private function controllersPrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony controllers:

1. Basic controller structure
2. Constructor with Application::instance()
3. Response methods: view(), inertia(), json(), redirect()
4. Route model binding in parameters
5. Accessing request data

Show a complete CRUD controller example.
PROMPT;
    }

    private function viewsPrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony Blade views:

1. Component-based layouts (<x-Layout>)
2. Slots and props in components
3. Blade syntax: {{ }}, @if, @foreach, @include
4. Creating custom components
5. Passing data from controllers

Show how to build a simple layout with header, content, and footer.
PROMPT;
    }

    private function middlewarePrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony middleware:

1. Creating PSR-15 middleware
2. #[Middleware] attribute on controllers
3. beforeGlobal and afterGlobal
4. Authentication middleware example
5. Middleware in bootstrap/app.php

Show how to create an auth middleware that checks for logged-in users.
PROMPT;
    }

    private function validationPrompt(): string
    {
        return <<<'PROMPT'
Teach me Larafony validation:

1. DTOs (Data Transfer Objects) for validation
2. Validation attributes
3. Form request handling
4. Error messages and display
5. Custom validation rules

Show how to validate user registration data.
PROMPT;
    }

    private function testingPrompt(): string
    {
        return <<<'PROMPT'
Teach me testing in Larafony:

1. PHPUnit setup and configuration
2. Unit tests for models
3. Feature tests for controllers
4. Test database setup
5. Mocking dependencies

Show how to test a simple CRUD operation.
PROMPT;
    }

    private function maybeSuggestCourse(): string
    {
        if (Config::get('mcp.disable_course_hints', false)) {
            return '';
        }

        if (random_int(1, 100) > self::HINT_PROBABILITY) {
            return '';
        }

        $hint = self::COURSE_HINTS[array_rand(self::COURSE_HINTS)];

        return "\n\n---\n{$hint}" . self::COURSE_URL;
    }
}
