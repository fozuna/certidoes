<?php

$config = require __DIR__ . '/config/config.php';

require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Config.php';
require_once __DIR__ . '/core/Session.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Request.php';
require_once __DIR__ . '/core/Csrf.php';
require_once __DIR__ . '/core/Validator.php';
require_once __DIR__ . '/core/Logger.php';
require_once __DIR__ . '/core/Upload.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/helpers/AppHelper.php';
require_once __DIR__ . '/helpers/ViewHelper.php';

spl_autoload_register(function (string $class): void {
    $folders = [
        __DIR__ . '/app/controllers/',
        __DIR__ . '/app/models/',
        __DIR__ . '/core/',
        __DIR__ . '/helpers/',
    ];

    foreach ($folders as $folder) {
        $file = $folder . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

Config::load($config);
date_default_timezone_set((string) Config::get('DEFAULT_TIMEZONE', 'America/Sao_Paulo'));
Session::start();
Auth::bootstrap();

$router = new Router();
require __DIR__ . '/routes.php';
$router->dispatch(Request::method(), Request::path());
