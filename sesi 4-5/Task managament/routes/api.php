<?php

use App\Http\Controllers\TodoController;


$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];


$uri = parse_url($requestUri, PHP_URL_PATH);


$todoController = new TodoController();


if ($uri === '/api/todos' && $requestMethod === 'GET') {
    $todoController->index();
    exit;
}


if ($uri === '/api/todos' && $requestMethod === 'POST') {
    $todoController->store();
    exit;
}


if (preg_match('#^/api/todos/([^/]+)$#', $uri, $matches) && $requestMethod === 'GET') {
    $todoController->show($matches[1]);
    exit;
}


if (preg_match('#^/api/todos/([^/]+)$#', $uri, $matches) && $requestMethod === 'PUT') {
    $todoController->update($matches[1]);
    exit;
}


if (preg_match('#^/api/todos/([^/]+)$#', $uri, $matches) && $requestMethod === 'DELETE') {
    $todoController->destroy($matches[1]);
    exit;
}


http_response_code(404);
header('Content-Type: application/json');
echo json_encode([
    'success' => false,
    'message' => 'Endpoint not found'
]);