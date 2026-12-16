<?php declare(strict_types=1);

namespace spriebsch\theFluentDeveloper;

use spriebsch\http\FakeHttpRequest;

require __DIR__ . '/../vendor/autoload.php';

$request = FakeHttpRequest::get('/profile');
$session = new FakeSession;
$session->set('username', 'John Doe');

var_dump(new Application()->test($request, $session));
