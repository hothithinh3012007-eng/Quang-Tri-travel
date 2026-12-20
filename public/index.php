<?php
declare(strict_types=1);

session_start();

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/config/database.php';
require ROOT_PATH . '/app/Core/helpers.php';

spl_autoload_register(static function (string $class): void {
    foreach (['Core', 'Models', 'Controllers'] as $directory) {
        $file = ROOT_PATH . '/app/' . $directory . '/' . $class . '.php';

        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

$router = new Router();
$router->get('/', 'HomeController@index');
$router->get('/locations', 'HomeController@locations');
$router->dispatch();
