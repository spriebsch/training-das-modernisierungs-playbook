<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use spriebsch\http\HttpResponse;

class PenController extends Controller
{
    public function overviewAction(): HttpResponse
    {
        $pens = $this->model('pen');
        $residents = [];
        foreach ($this->model('animal')->stock() as $animal) {
            $residents[$animal['box']][] = $animal['name'];
        }

        $this->view->assign('residents', $residents);
        $this->view->assign('pens', $pens->occupancy());
        $this->view->assign('moves', $pens->recentMoves());
        return $this->render('pens', 'Gehegebelegung');
    }

    public function transferAction(): HttpResponse
    {
        $pens = $this->model('pen');
        $response = $this->save(fn() => $pens->move($this->input), 'Verlegung eingetragen.', '/gehege');
        if ($response) {
            return $response;
        }

        $this->view->assign('animals', $this->model('animal')->choices());
        $this->view->assign('pens', $pens->available());
        return $this->render('transfer', 'Tier verlegen');
    }
}
