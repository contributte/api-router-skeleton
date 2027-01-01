<?php declare(strict_types = 1);

namespace Tests\Cases\Integration\Routing;

use Nette\Http\Request;
use Nette\Http\UrlScript;
use Nette\Routing\Router;
use Tester\Assert;
use Tests\Toolkit\Container as TestContainer;

require_once __DIR__ . '/../../../bootstrap.php';

$container = TestContainer::create();
$container->initialize();
$router = $container->getByType(Router::class);

$match = static fn (string $method, string $path): ?array => $router->match(
	new Request(new UrlScript('http://localhost' . $path, '/'), method: $method)
);

test('Routes of controllers are registered', function () use ($match): void {
	Assert::same('Ping', $match('GET', '/api/ping')['presenter'] ?? null);
	Assert::same('Login', $match('POST', '/api/login')['presenter'] ?? null);
});

test('Unknown path and method are not matched', function () use ($match): void {
	Assert::null($match('GET', '/api/unknown'));
	Assert::null($match('GET', '/api/login'));
});
