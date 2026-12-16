<?php

declare(strict_types=1);

use App\Controllers\HealthController;
use App\Controllers\HomeController;
use App\Controllers\PrototypeController;
use App\Core\Request;
use App\Core\Response;

$home = new HomeController(
    $app['request'],
    $app['view'],
    $app['session'],
    $app['csrf'],
    $app['validator'],
    $app['config'],
);
$health = new HealthController();
$prototype = new PrototypeController($app['request'], $app['view']);
$router = $app['router'];

$router->get('/', [$home, 'index']);
$router->post('/example', [$home, 'submitExample']);
$router->get('/health', [$health, 'index']);
$router->get('/prototipo', [$prototype, 'index']);
$router->get('/prototipo/explorar', [$prototype, 'explore']);
$router->get('/prototipo/minha-lista', [$prototype, 'library']);
$router->get('/prototipo/lancamentos', [$prototype, 'releases']);
$router->get('/prototipo/perfil', [$prototype, 'profile']);
$router->get('/prototipo/perfil/historico', [$prototype, 'history']);
$router->get('/prototipo/titulo/{id}', [$prototype, 'media']);
$router->fallback(static function (Request $request) use ($app): Response {
    return Response::html($app['view']->render('pages/404', [
        'title' => 'Page not found',
        'path' => $request->path(),
    ]), 404);
});

return $router;
