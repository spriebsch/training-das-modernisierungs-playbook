<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DomainException;
use spriebsch\http\HtmlContentHttpResponse;
use spriebsch\http\HttpRequest;
use spriebsch\http\HttpResponse;
use spriebsch\http\TemporaryRedirectHttpResponse;

abstract class Controller
{
    protected View $view;
    protected array $input = [];

    public function __construct(
        protected HttpRequest $request,
        protected Session $session,
        protected Database $db
    ) {
        $this->view = new View();
        foreach ($request->formData() as $key => $value) {
            if (is_string($value)) {
                $this->input[$key] = trim($value);
            }
        }
    }

    protected function model(string $name): Model
    {
        $class = __NAMESPACE__ . '\\' . ucfirst($name) . 'Model';
        return new $class($this->db);
    }

    protected function parameter(string $key): string
    {
        if (!$this->request->hasParameter($key)) {
            return '';
        }
        try {
            return trim($this->request->parameterAsString($key));
        } catch (\RuntimeException) {
            return '';
        }
    }

    protected function save(callable $change, string $message, string $target): ?HttpResponse
    {
        if (!$this->request->isPost()) {
            return null;
        }

        try {
            $this->db->write($change);
        } catch (DomainException $error) {
            $this->view->assign('error', $error->getMessage());
            return null;
        }

        $this->session->set('notice', $message);
        return new TemporaryRedirectHttpResponse($target);
    }

    protected function render(string $template, string $title): HttpResponse
    {
        if ($this->session->has('notice')) {
            $this->view->assign('notice', $this->session->get('notice'));
            $this->session->unset('notice');
        }
        $this->view->assign('values', $this->input);
        $this->view->assign('token', $this->session->get('token'));
        $this->view->assign('path', $this->request->path()->asString());
        return new HtmlContentHttpResponse($this->view->render($template, $title));
    }
}
