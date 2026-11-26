<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer\Collision\Tests\Renderer;

use Componenta\Error\ErrorOccurrence;
use Componenta\Error\Context\CliContext;
use Componenta\Error\Renderer\CollisionRenderer;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class HandlerStateTest extends TestCase
{
    public function testRendererDoesNotReplaceProcessErrorHandler(): void
    {
        $previous = static fn (): bool => true;
        set_error_handler($previous);
        try {
            $renderer = new CollisionRenderer();
            $firstMarker = bin2hex(random_bytes(16));
            $secondMarker = bin2hex(random_bytes(16));
            $first = $renderer->render(new ErrorOccurrence(new RuntimeException($firstMarker), 'ERR-test'), CliContext::fromArgv());
            $second = $renderer->render(new ErrorOccurrence(new RuntimeException($secondMarker), 'ERR-test'), CliContext::fromArgv());
            unset($renderer);
            $probe = set_error_handler(static fn (): bool => true);
            restore_error_handler();
            self::assertSame($previous, $probe);
            self::assertSame('text/plain; charset=utf-8', $first->contentType);
            self::assertSame('text/plain; charset=utf-8', $second->contentType);
            self::assertStringContainsString($firstMarker, $first->content);
            self::assertStringNotContainsString($firstMarker, $second->content);
            self::assertStringContainsString($secondMarker, $second->content);
        } finally {
            restore_error_handler();
        }
    }
}
