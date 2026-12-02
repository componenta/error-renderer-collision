<?php

declare(strict_types=1);

namespace Componenta\Error\Renderer;

use Componenta\Error\Context\CliErrorContextInterface;
use Componenta\Error\ErrorContextInterface;
use Componenta\Error\ErrorOccurrence;
use InvalidArgumentException;
use NunoMaduro\Collision\Handler;
use NunoMaduro\Collision\Writer;
use Symfony\Component\Console\Output\BufferedOutput;
use Whoops\Run;

/** Renders CLI errors without registering or unregistering global PHP handlers. */
final readonly class CollisionRenderer implements ErrorRendererInterface
{
    public function render(ErrorOccurrence $error, ErrorContextInterface $context): RenderedError
    {
        if (!$context instanceof CliErrorContextInterface) {
            throw new InvalidArgumentException('Collision requires CLI context.');
        }
        $run = new Run();
        $run->allowQuit(false);
        $run->writeToOutput(false);
        $run->sendHttpCode(false);
        $output = new BufferedOutput();
        $run->pushHandler(new Handler(new Writer(output: $output)));
        try {
            $run->handleException($error->exception);
        } finally {
            $run->popHandler();
        }

        return new RenderedError($output->fetch(), 'text/plain; charset=utf-8');
    }

    public function supports(ErrorOccurrence $error, ErrorContextInterface $context): bool
    {
        return $context instanceof CliErrorContextInterface;
    }
}
