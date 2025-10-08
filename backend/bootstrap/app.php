<?php

$basePath = dirname(__DIR__);
if (isset($_ENV) && is_array($_ENV) && array_key_exists('APP_BASE_PATH', $_ENV) && $_ENV['APP_BASE_PATH']) {
    $basePath = $_ENV['APP_BASE_PATH'];
} elseif (false !== getenv('APP_BASE_PATH')) {
    $envBase = getenv('APP_BASE_PATH');
    if ($envBase) {
        $basePath = $envBase;
    }
}

$app = new Illuminate\Foundation\Application($basePath);

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);


return $app;
