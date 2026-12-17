<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use spriebsch\http\HttpResponse;

class AnimalController extends Controller
{
    public function indexAction(): HttpResponse
    {
        $animals = $this->model('animal');
        $species = $this->parameter('art');
        $search = $this->parameter('suche');
        $this->view->assign('species', $animals->species());
        $this->view->assign('selected', $species);
        $this->view->assign('search', $search);
        $this->view->assign('rows', $animals->stock($species, $search));
        $this->view->assign('states', AnimalModel::STATES);
        return $this->render('stock', 'Tierbestand');
    }

    public function admitAction(): HttpResponse
    {
        $animals = $this->model('animal');
        $response = $this->save(fn() => $animals->register($this->input), 'Fundtier aufgenommen.', '/');
        if ($response) {
            return $response;
        }

        $this->view->assign('species', $animals->species());
        $this->view->assign('pens', $this->model('pen')->available());
        return $this->render('admit', 'Fundtier aufnehmen');
    }
}
