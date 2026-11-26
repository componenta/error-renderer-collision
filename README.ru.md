# Componenta Error Renderer Collision

Интеграция рендерера Collision для `componenta/error-handler`. Пакет адаптирует консольный рендеринг Nuno Maduro Collision к `ErrorRendererInterface`.

## Установка

```bash
composer require componenta/error-renderer-collision
```

## Основной API

```php
use Componenta\Error\Renderer\CollisionRenderer;

$renderer = new CollisionRenderer();
$error = (new \Componenta\Error\ErrorOccurrenceFactory())->create($exception);
$result = $renderer->render($error, $context);
$output = (string) $result;
$contentType = $result->contentType;
```

`CollisionRenderer` в первую очередь полезен для CLI-контекстов.

## Граница пакета

Пакет только рендерит исключение. Он не регистрирует консольные слушатели и не определяет политику логирования.

Метод `render()` возвращает объект `RenderedError` из ядра с полями `content`, `contentType` и преобразованием в строку. Требуется Error Handler 2.
