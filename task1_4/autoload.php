<?php
declare(strict_types=1);

spl_autoload_register(function (string $className): void {
    $path = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';

    if (file_exists($path)) {
        require_once $path;
    }
});
