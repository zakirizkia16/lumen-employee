<?php
$router->get('/', function () { return redirect('/employees'); });
$router->get('/login', 'AuthController@show');
$router->post('/login', 'AuthController@login');
$router->group(['middleware' => 'auth'], function ($router) {
    $router->post('/logout', 'AuthController@logout');
    $router->get('/employees', 'EmployeeController@index');
    $router->get('/employees/create', 'EmployeeController@create');
    $router->post('/employees', 'EmployeeController@store');
    $router->get('/employees/{id:[0-9]+}/edit', 'EmployeeController@edit');
    $router->get('/employees/{id:[0-9]+}', 'EmployeeController@show');
    $router->post('/employees/{id:[0-9]+}/update', 'EmployeeController@update');
    $router->post('/employees/{id:[0-9]+}/delete', 'EmployeeController@destroy');
});
