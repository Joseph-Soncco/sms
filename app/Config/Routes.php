<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'SmsController::showForm');
$routes->post('/send-sms', 'SmsController::processRequest');

$routes->get('/reportes/r1', 'ReportsController::getReport1');
