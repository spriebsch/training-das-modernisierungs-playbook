<?php declare(strict_types=1);

use spriebsch\http\RealHttpRequest;
use spriebsch\wildlife\Application;
use spriebsch\wildlife\Database;
use spriebsch\wildlife\RealSession;

require __DIR__ . '/../vendor/autoload.php';

date_default_timezone_set('Europe/Berlin');
session_save_path(sys_get_temp_dir());
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

$request = RealHttpRequest::fromSuperglobals();
$app = new Application(new Database(), new RealSession());
$app->process($request)->send();
