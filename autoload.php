<?php
spl_autoload_register(function ($class) {
    $baseDir = __DIR__;

    $paths = [
        $baseDir . '/controllers/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

foreach (glob(__DIR__ . '/helper/*.php') as $helperFile) {
    require_once $helperFile;
}
