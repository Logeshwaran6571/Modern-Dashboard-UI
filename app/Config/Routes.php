<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->setDefaultController('Dashboard');
$routes->setDefaultMethod('index');
