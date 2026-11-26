<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer;

use Componenta\Error\Context\CliErrorContextInterface;
use Componenta\Error\ErrorContextInterface;
use InvalidArgumentException;
use NunoMaduro\Collision\Handler;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;
use Whoops\Run;

/** Renders CLI errors without registering or unregistering global PHP handlers. */
final readonly class CollisionRenderer implements ErrorRendererInterface
{
    public function render(Throwable $exception, ErrorContextInterface $context): RenderedError
    {
        if (!$context instanceof CliErrorContextInterface) {
            throw new InvalidArgumentException('Collision requires CLI context.');
        }
        $run = new Run();
        $run->allowQuit(false);
        $run->writeToOutput(false);
        $run->sendHttpCode(false);
        $output = new BufferedOutput();
        $run->pushHandler((new Handler())->setOutput($output));
        $run->handleException($exception);

        return new RenderedError($output->fetch(), 'text/plain; charset=utf-8');
    }

    public function supports(Throwable $exception, ErrorContextInterface $context): bool
    {
        return $context instanceof CliErrorContextInterface;
    }
}
