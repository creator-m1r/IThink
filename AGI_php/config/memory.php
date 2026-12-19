<?php
declare(strict_types=1);

/*
 * Infrastructure-only configuration.
 * No concepts, facts, algorithms, skills, prompts, or domain knowledge belong here.
 */
return [
    'driver' => 'sqlite',
    'database_path' => 'var/memory/ithink.sqlite',
    'busy_timeout_ms' => 5000,
];
