<?php

$debug = filter_var($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG') ?? false, FILTER_VALIDATE_BOOLEAN);

ini_set('display_errors', $debug ? '1' : '0');
ini_set('display_startup_errors', $debug ? '1' : '0');
error_reporting(E_PARSE | E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_RECOVERABLE_ERROR);
set_error_handler(function ($errno, $errstr, $errfile, $errline) use ($debug) {
	header('Content-Type: application/json');
	if ($debug) {
		echo json_encode(['error' => $errstr, 'file' => $errfile, 'line' => $errline]);
	} else {
		echo json_encode(['error' => 'internal_server_error']);
	}
	exit;
});

set_exception_handler(function ($exception) use ($debug) {
	header('Content-Type: application/json');
	if ($debug) {
		echo json_encode(['error' => $exception->getMessage()]);
	} else {
		echo json_encode(['error' => 'internal_server_error']);
	}
	exit;
});

$entityManager = require __DIR__ . '/../src/Infrastructure/Persistence/Doctrine/bootstrap.php';

use App\Http\Routing\RouteCollection;

$routes = new RouteCollection(__DIR__ . '/../config/routes.php');
$app = new App\Http\Routing\Router($routes);
