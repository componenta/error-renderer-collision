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
            $first = $renderer->render(new RuntimeException('first marker'), CliContext::fromArgv());
            $second = $renderer->render(new RuntimeException('second marker'), CliContext::fromArgv());
            unset($renderer);
            $probe = set_error_handler(static fn (): bool => true);
            restore_error_handler();
            self::assertSame($previous, $probe);
            self::assertStringContainsString('first marker', $first);
            self::assertStringNotContainsString('first marker', $second);
            self::assertStringContainsString('second marker', $second);
        } finally {
            restore_error_handler();
        }
    }
}
