<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer\Collision\Tests\Renderer;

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
            $first = $renderer->render(new RuntimeException($firstMarker), CliContext::fromArgv());
            $second = $renderer->render(new RuntimeException($secondMarker), CliContext::fromArgv());
            unset($renderer);
            $probe = set_error_handler(static fn (): bool => true);
            restore_error_handler();
            self::assertSame($previous, $probe);
            self::assertStringContainsString($firstMarker, $first);
            self::assertStringNotContainsString($firstMarker, $second);
            self::assertStringContainsString($secondMarker, $second);
        } finally {
            restore_error_handler();
        }
    }
}
