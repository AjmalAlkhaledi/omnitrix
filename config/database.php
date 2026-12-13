<?php

declare(strict_types=1);

use Omnitrix\Config\Env;

$driver = Env::get('DB_DRIVER');
if ($driver === null) {
    foreach (['DB_DATABASE', 'DB_HOST', 'DB_PORT', 'DB_USERNAME', 'DB_PASSWORD'] as $legacy) {
        if (Env::get($legacy) !== null) {
            throw new InvalidArgumentException("Set DB_DRIVER explicitly: {$legacy} is configured but the database driver is not.");
        }
    }
    $driver = 'sqlite';
}
if ($driver === 'sqlite') {
    $file = Env::get('DB_DATABASE', 'database/database.sqlite');
    if ($file === null || $file === '') {
        throw new InvalidArgumentException('DB_DATABASE must be a SQLite filename or :memory:');
    }

    return [
        'driver' => 'sqlite',
        'database' => $file === ':memory:' || str_starts_with($file, '/') ? $file : dirname(__DIR__) . '/' . $file,
        'pool' => ['max' => Env::int('DB_POOL_MAX', 1)],
    ];
}

$postgres = in_array($driver, ['pgsql', 'postgres', 'postgresql'], true);

return [
    'driver' => $driver,
    'host' => Env::get('DB_HOST', '127.0.0.1') ?? '127.0.0.1',
    'port' => Env::int('DB_PORT', $postgres ? 5432 : 3306),
    'database' => Env::get('DB_DATABASE', 'omnitrix') ?? 'omnitrix',
    'username' => Env::get('DB_USERNAME', 'omnitrix') ?? 'omnitrix',
    'password' => Env::get('DB_PASSWORD', '') ?? '',
    'charset' => $postgres ? 'utf8' : 'utf8mb4',

    // Seconds a single statement may run (enforced by the server).
    'statement_timeout' => 30.0,

    // Primary-key row cache in Redis (needs config/redis.php). Lookups by key are served from
    // it; writes invalidate exactly the rows they change. List the tables to cache:
    // 'cache' => ['tables' => ['users', 'products'], 'ttl' => 300],
    // Cached queries (->cache(60)) may filter on these columns:
    // 'cache' => ['tables' => ['users'], 'queries' => ['posts' => ['user_id', 'status']]],

    // Connections per worker process: total = workers × max.
    'pool' => [
        'min' => 1,
        'max' => Env::int('DB_POOL_MAX', 10),
        'acquire_timeout' => 5.0,
    ],
];
