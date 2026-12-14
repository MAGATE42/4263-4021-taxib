<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\AuthController;
use App\Controller\EspaceController;
use App\Controller\VoyageController;
// use App\Controller\HomeController;
use App\Middleware\AdminMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\ManagerMiddleware;
use App\Middleware\SecurityHeadersMiddleware;
use App\Middleware\UserMiddleware;
use flight\net\Router;

$router->group('', function (Router $router) {
    $router->get('/', [AuthController::class, 'showLogin']);
    $router->get('/connexion', [AuthController::class, 'showLogin']);
    $router->post('/connexion', [AuthController::class, 'login']);
    $router->post('/deconnexion', [AuthController::class, 'logout']);
    $router->get('/voyages', [VoyageController::class, 'index']);
    $router->get('/voyages/@id:[0-9]+', [VoyageController::class, 'show']);
    $router->get('/mon-espace', [EspaceController::class, 'voyageur'])->addMiddleware(UserMiddleware::class);
    $router->get('/gestion', [EspaceController::class, 'gestion'])->addMiddleware(ManagerMiddleware::class);
    $router->get('/admin', [EspaceController::class, 'admin'])->addMiddleware(AdminMiddleware::class);
}, [SecurityHeadersMiddleware::class, CsrfMiddleware::class]);
