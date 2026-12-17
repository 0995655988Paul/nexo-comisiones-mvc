<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Comisiones::index');
$routes->get('ventas', 'Comisiones::ventas');
$routes->get('reglas', 'Comisiones::reglas');
$routes->get('exportar', 'Comisiones::exportar');
