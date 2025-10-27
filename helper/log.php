<?php

define('LOG_PATH', dirname(__DIR__) . '/storage/logs/');

if (!is_dir(LOG_PATH)) {
    mkdir(LOG_PATH, 0777, true);
}

function log_message($message, $filename = 'app.log')
{
    $file = LOG_PATH . $filename;

    $time = date('Y-m-d H:i:s');
    $entry = "[$time] $message" . PHP_EOL . PHP_EOL;

    file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);
}
