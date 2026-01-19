<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\LoginController;
use App\Controllers\MenuController;
use App\Controllers\TaskController;
use App\Controllers\LookUpController;
use App\Controllers\UserController;
/**
 * @var RouteCollection $routes
 */
$routes->group('api', function($routes){
    $routes->get('test', function() {
        return service('response')
            ->setJSON(['message' => 'Hello world']);
    });

    $routes->post('login', 'LoginController::login');

    $routes->get('menu/getmenu','MenuController::getmenu');
    $routes->get('menu/getuseraccess', 'MenuController::getuseraccess');

    $routes->post('lookup/getlookup','LookUpController::getlookup');

    $routes->get('task/getrecenttask', 'TaskController::getrecenttask');
    $routes->get('task/getmytask', 'TaskController::getmytask');
    $routes->post('task/save', 'TaskController::save');
    $routes->get('task/databyid', 'TaskController::databyid');
    $routes->post('task/deletebyid', 'TaskController::deletebyid');
    $routes->get('task/getallusertask', 'TaskController::getallusertask');
    $routes->get('task/usertaskbyid', 'TaskController::usertaskbyid');

    $routes->get('users/getusers','UserController::getusers');
    $routes->post('users/save','UserController::save');
    $routes->get('users/databyid','UserController::databyid');
});
