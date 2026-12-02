<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Prompts;

use Mcp\Server\Capability\Attribute\McpPrompt;
use Mcp\Server\Capability\Attribute\Schema;
use Mcp\Schema\Content\PromptMessage;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\Role;

/**
 * MCP prompt for debugging Larafony applications.
 *
 * Generates contextual debugging prompts for common issues.
 */
class DebugHelperPrompt
{
    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'debug_error',
        description: 'Get help debugging an error in your Larafony application',
    )]
    public function debugError(
        #[Schema(type: 'string', description: 'The error message or stack trace')]
        string $error,
        #[Schema(type: 'string', description: 'File where the error occurred (optional)')]
        ?string $file = null,
    ): array {
        $fileContext = $file ? "\n\nFile: {$file}" : '';

        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent(<<<PROMPT
I'm getting this error in my Larafony application:{$fileContext}

```
{$error}
```

Help me debug this:
1. What does this error mean?
2. What are the likely causes in a Larafony context?
3. How can I fix it?

Consider Larafony-specific issues:
- Route attribute syntax
- Model relationship attributes
- Container binding issues
- Middleware configuration
- View component issues
PROMPT),
            ),
        ];
    }

    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'debug_route',
        description: 'Debug why a route is not working',
    )]
    public function debugRoute(
        #[Schema(description: 'The URL path that is not working', type: 'string')]
        string $path,
        #[Schema(description: 'HTTP method (GET, POST, etc.)', type: 'string')]
        string $method = 'GET',
        #[Schema(description: 'Expected behavior', type: 'string')]
        ?string $expected = null,
    ): array {
        $expectedText = $expected ? "\n\nExpected: {$expected}" : '';

        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent(<<<PROMPT
My route is not working:
- Path: {$path}
- Method: {$method}{$expectedText}

Help me debug:
1. Is the #[Route] attribute correct?
2. Is the controller registered/discoverable?
3. Are there conflicting routes?
4. Is the controller method signature correct?
5. Are there middleware issues?

In Larafony, routes are defined via attributes:
#[Route('/path', 'METHOD')]
#[Route('/path/{param}', 'GET')]
PROMPT),
            ),
        ];
    }

    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'debug_model',
        description: 'Debug model/database issues',
    )]
    public function debugModel(
        #[Schema(description: 'The model class name', type: 'string')]
        string $model,
        #[Schema(description: 'The issue description', type: 'string')]
        string $issue,
    ): array {
        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent(<<<PROMPT
I'm having an issue with my {$model} model:

{$issue}

Help me debug:
1. Is the model structure correct (property hooks)?
2. Is \$fillable set correctly?
3. Are relationship attributes correct?
   - #[BelongsTo], #[HasMany], #[BelongsToMany]
4. Is the table/migration correct?
5. Are there any N+1 query issues?

Larafony models use:
- Property hooks for change tracking
- Attribute-based relationships
- #[CastUsing] for type casting
PROMPT),
            ),
        ];
    }

    /**
     * @return array<int, PromptMessage>
     */
    #[McpPrompt(
        name: 'debug_view',
        description: 'Debug Blade view rendering issues',
    )]
    public function debugView(
        #[Schema(description: 'The view name or path', type: 'string')]
        string $view,
        #[Schema(description: 'The issue description', type: 'string')]
        string $issue,
    ): array {
        return [
            new PromptMessage(
                role: Role::User,
                content: new TextContent(<<<PROMPT
I'm having an issue with my Blade view "{$view}":

{$issue}

Help me debug:
1. Is the view path correct?
2. Is the component syntax correct (<x-Layout>)?
3. Are variables being passed correctly?
4. Is there a Blade syntax error?
5. Is the component file in the right location?

Larafony views use:
- Component-based layouts: <x-Layout>...</x-Layout>
- Slots: {!! \$slot !!}
- Props: {{ \$title ?? 'Default' }}
PROMPT),
            ),
        ];
    }
}
