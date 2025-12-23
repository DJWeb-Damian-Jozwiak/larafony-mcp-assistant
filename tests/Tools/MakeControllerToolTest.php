<?php

declare(strict_types=1);

namespace Larafony\McpAssistant\Tests\Tools;

use Larafony\Framework\Core\Helpers\CommandCaller;
use Larafony\McpAssistant\Tools\MakeControllerTool;
use Mcp\Schema\Content\TextContent;
use PHPUnit\Framework\TestCase;

class MakeControllerToolTest extends TestCase
{
    public function testCreatesControllerSuccessfully(): void
    {
        $commandCaller = $this->createMock(CommandCaller::class);
        $commandCaller->expects($this->once())
            ->method('call')
            ->with('make:controller', ['UserController'], [])
            ->willReturn(0);

        $tool = new MakeControllerTool($commandCaller);
        $result = $tool->make('UserController');

        $this->assertInstanceOf(TextContent::class, $result);
        $this->assertStringContainsString("Controller 'UserController' created successfully", $result->text);
        $this->assertStringContainsString('Next steps:', $result->text);
    }

    public function testCreatesResourceController(): void
    {
        $commandCaller = $this->createMock(CommandCaller::class);
        $commandCaller->expects($this->once())
            ->method('call')
            ->with('make:controller', ['PostController'], ['--resource' => true])
            ->willReturn(0);

        $tool = new MakeControllerTool($commandCaller);
        $result = $tool->make('PostController', resource: true);

        $this->assertStringContainsString('CRUD actions', $result->text);
        $this->assertStringContainsString('index, show, create, store, edit, update, destroy', $result->text);
    }

    public function testCreatesApiController(): void
    {
        $commandCaller = $this->createMock(CommandCaller::class);
        $commandCaller->expects($this->once())
            ->method('call')
            ->with('make:controller', ['ApiController'], ['--api' => true])
            ->willReturn(0);

        $tool = new MakeControllerTool($commandCaller);
        $result = $tool->make('ApiController', api: true);

        $this->assertStringContainsString('created successfully', $result->text);
    }

    public function testHandlesCommandFailure(): void
    {
        $commandCaller = $this->createMock(CommandCaller::class);
        $commandCaller->expects($this->once())
            ->method('call')
            ->willReturn(1);

        $tool = new MakeControllerTool($commandCaller);
        $result = $tool->make('FailController');

        $this->assertStringContainsString('Error:', $result->text);
        $this->assertStringContainsString('exit code: 1', $result->text);
    }

    public function testHandlesException(): void
    {
        $commandCaller = $this->createMock(CommandCaller::class);
        $commandCaller->expects($this->once())
            ->method('call')
            ->willThrowException(new \RuntimeException('Command not found'));

        $tool = new MakeControllerTool($commandCaller);
        $result = $tool->make('BrokenController');

        $this->assertStringContainsString('Error:', $result->text);
        $this->assertStringContainsString('Command not found', $result->text);
    }
}
