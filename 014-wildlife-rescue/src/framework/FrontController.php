<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use spriebsch\http\BadRequestHttpResponse;
use spriebsch\http\HttpRequest;
use spriebsch\http\HttpResponse;
use spriebsch\http\NotFoundHttpResponse;

abstract class FrontController
{
    public function __construct(private Database $db, private Session $session) {}

    abstract protected function routes(): array;

    public function process(HttpRequest $request): HttpResponse
    {
        $route = $this->routes()[$request->path()->asString()] ?? null;
        if (!$route) {
            return new NotFoundHttpResponse('Seite nicht gefunden');
        }

        $this->session->start('wildlife');
        try {
            if (!$this->session->has('token')) {
                $this->session->set('token', bin2hex(random_bytes(24)));
            }

            $token = $request->formData()['token'] ?? '';
            if (!$request->isGet() && (!$request->isPost() || empty($route[2]) ||
                !is_string($token) || !hash_equals($this->session->get('token'), $token))) {
                return new BadRequestHttpResponse();
            }

            [$class, $action] = $route;
            $controller = new $class($request, $this->session, $this->db);
            return $controller->{$action . 'Action'}();
        } finally {
            $this->session->close();
        }
    }
}
