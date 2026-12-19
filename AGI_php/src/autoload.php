<?php
declare(strict_types=1);

/*
 * Minimal PSR-4 autoloader so the project runs without `composer install`.
 * If Composer is used, vendor/autoload.php takes precedence in bin/ithink.php.
 * Source: project layout AGI_php/src/**, namespace IThink\AgiPhp\.
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'IThink\\AgiPhp\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// Multi-class execution boundary is loaded explicitly; it is not a class-name-matched file.
require_once __DIR__ . '/ProcessorExecution.php';
