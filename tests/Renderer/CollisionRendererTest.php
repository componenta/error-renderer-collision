<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer\Collision\Tests\Renderer;

use Componenta\Error\ErrorOccurrence;
use Componenta\Error\Context\CliContext;
use Componenta\Error\Context\HttpContext;
use Componenta\Error\Renderer\CollisionRenderer;
use InvalidArgumentException;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use WeakReference;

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

    public function testRenderingLeavesTheCallerOutputAndDecorationAlone(): void
    {
        $output = new BufferedOutput(decorated: true);
        $output->write('caller output');
        $context = new CliContext(new ArrayInput([]), $output);
        $error = new ErrorOccurrence(new RuntimeException('Buffered rendering'), 'ERR-buffer');
        $renderer = new CollisionRenderer();

        self::assertTrue($renderer->supports($error, $context));
        ob_start();
        try {
            $rendered = $renderer->render($error, $context);
            self::assertSame('', ob_get_contents());
        } finally {
            ob_end_clean();
        }

        self::assertStringContainsString('Buffered rendering', $rendered->content);
        self::assertTrue($output->isDecorated());
        self::assertSame('caller output', $output->fetch());
    }

    public function testUnsupportedHttpContextFailsBeforeRendering(): void
    {
        $renderer = new CollisionRenderer();
        $context = new HttpContext(new ServerRequest('GET', '/'));
        $error = new ErrorOccurrence(new RuntimeException('HTTP context'), 'ERR-http');

        self::assertFalse($renderer->supports($error, $context));
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Collision requires CLI context.');
        $renderer->render($error, $context);
    }

    public function testRenderReleasesTheExceptionWithoutCyclicCollection(): void
    {
        $wasEnabled = gc_enabled();
        gc_disable();
        try {
            $error = new ErrorOccurrence(new RuntimeException('Released after rendering'), 'ERR-release');
            $exception = WeakReference::create($error->exception);
            $result = (new CollisionRenderer())->render($error, CliContext::fromArgv());
            unset($error);

            self::assertStringContainsString('Released after rendering', $result->content);
            self::assertNull($exception->get());
        } finally {
            if ($wasEnabled) {
                gc_enable();
            }
        }
    }
}
