<?php
function getmessage($statusCode, $message, $data = null)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');

    return json_encode([
        'status' => $statusCode,
        'message' => $message,
        'data' => $data
    ]);
}
