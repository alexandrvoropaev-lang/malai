<?php

chdir(dirname(__DIR__));
require 'vendor/autoload.php';

$router = new \App\Router();
$router->run();
