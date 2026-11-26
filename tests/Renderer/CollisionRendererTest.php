<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer\Collision\Tests\Renderer;

use Componenta\Error\ErrorOccurrence;
use Componenta\Error\Context\CliContext;
use Componenta\Error\Renderer\CollisionRenderer;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[TestDox('CollisionRenderer')]
final class CollisionRendererTest extends TestCase
{
    public function testRenderReturnsExceptionOutput(): void
    {
        $renderer = new CollisionRenderer();
        $exception = new RuntimeException('Collision renderer test');

        $output = $renderer->render(new ErrorOccurrence($exception, 'ERR-test'), CliContext::fromArgv());

        self::assertSame('text/plain; charset=utf-8', $output->contentType);
        self::assertSame($output->content, (string) $output);
        self::assertStringContainsString('Collision renderer test', $output->content);
    }
}
