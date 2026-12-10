<?php

declare(strict_types=1);

use Pixelbrackets\MarkdownMiniPage\MarkdownMiniPage;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(false, true, false);

// Wrap content into the HTML layout and write it to the response
$renderPage = function (Response $response, string $title, string $content): Response {
    $siteName = getenv('APP_NAME') ?: 'Microsite';
    $navigation = '[Home](/) | [About](/about) | [Status API](/api/status)';
    $template = (new MarkdownMiniPage())
        ->setStylesheet('barebone')
        ->setTitle($title . ' - ' . $siteName)
        ->setContent($navigation . PHP_EOL . PHP_EOL . $content);

    $response->getBody()->write($template->getMarkup());
    return $response;
};

$app->get('/', function (Request $request, Response $response) use ($renderPage): Response {
    $content = '# Welcome' . PHP_EOL . PHP_EOL
        . 'Site up and running.';
    return $renderPage($response, 'Welcome', $content);
});

$app->get('/about', function (Request $request, Response $response) use ($renderPage): Response {
    $content = '# About' . PHP_EOL . PHP_EOL
        . 'Built with the [microsite-skeleton](https://packagist.org/packages/pixelbrackets/microsite-skeleton).';
    return $renderPage($response, 'About', $content);
});

$app->get('/api/status', function (Request $request, Response $response): Response {
    $response->getBody()->write(json_encode(['status' => 'ok'], JSON_THROW_ON_ERROR));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();
