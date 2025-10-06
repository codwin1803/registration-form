<?php

require_once 'Router.php';  // Include the router class
require_once 'HomeController.php';  // Include the controller class

// Initialize the router
$router = new Router();

// Register routes
$router->add('GET', '/', 'HomeController@index');  // Home page
$router->add('GET', '/show/{id}', 'HomeController@show');  // Show a specific item

// Dispatch the request to the appropriate controller and action
$router->dispatch();
?>
