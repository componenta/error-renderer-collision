# Componenta Error Renderer Collision

Collision renderer integration for `componenta/error-handler`. It adapts Nuno Maduro Collision console rendering to `ErrorRendererInterface`.

## Installation

```bash
composer require componenta/error-renderer-collision
```

## Main API

```php
use Componenta\Error\Renderer\CollisionRenderer;

$renderer = new CollisionRenderer();
$error = (new \Componenta\Error\ErrorOccurrenceFactory())->create($exception);
$result = $renderer->render($error, $context);
$output = (string) $result;
$contentType = $result->contentType;
```

`CollisionRenderer` accepts CLI contexts. It writes diagnostic details to its
own buffer and preserves the caller's output and decoration settings. Collision
may include stack traces, source excerpts and argument values in that buffer.

## Boundary

This package only renders an exception. It does not register console listeners and does not decide reporting policy.

`render()` returns the core `RenderedError` value, with `content`, `contentType`, and explicit string conversion. Requires Error Handler 2.
