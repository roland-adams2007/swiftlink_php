<?php
function handleRoute($method, $expectedMethod, $className, $functionName, $data)
{
    if ($method !== $expectedMethod) {
        http_response_code(405);
        echo json_encode(['error' => "$functionName requires $expectedMethod"]);
        exit();
    }

    if (!class_exists($className)) {
        http_response_code(500);
        echo json_encode(['error' => "Class $className not found"]);
        exit();
    }

    $obj = new $className($GLOBALS['conn'], $data);

    if (!method_exists($obj, $functionName)) {
        http_response_code(500);
        echo json_encode(['error' => "Method $functionName not found in $className"]);
        exit();
    }

    $response = $obj->$functionName($GLOBALS['conn'], $data);
    echo json_encode($response);
    exit();
}


switch ($route) {
    case 'url':
        handleRoute($method, 'POST', 'UrlController', 'shortenUrl', $data);
        break;
    case 'url/get':
        handleRoute($method, 'GET', 'UrlController', 'findAlias', $data);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
        exit();
}
