<?php

// Enforce isolation before Laravel or Dotenv can load local configuration.
$cachePrefix = sys_get_temp_dir().'/laravelops-phpunit-'.bin2hex(random_bytes(8));
$environment = [
    'APP_ENV' => 'testing',
    'APP_KEY' => 'base64:'.base64_encode(str_repeat('t', 32)),
    'APP_DEBUG' => 'false',
    'APP_URL' => 'http://localhost',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DATABASE_URL' => '',
    'CACHE_DRIVER' => 'array',
    'SESSION_DRIVER' => 'array',
    'MAIL_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'BCRYPT_ROUNDS' => '4',
];
foreach (['CONFIG', 'SERVICES', 'PACKAGES', 'ROUTES', 'EVENTS'] as $cache) {
    $environment['APP_'.$cache.'_CACHE'] = $cachePrefix.'-'.strtolower($cache).'.php';
}
foreach ($environment as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $_SERVER[$name] = $value;
}

require_once __DIR__.'/../vendor/autoload.php';
