<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use DateTimeImmutable;
use spriebsch\http\HttpResponse;

class ReleaseController extends Controller
{
    public function releaseAction(): HttpResponse
    {
        $model = $this->model('release');
        $response = $this->save(fn() => $model->record($this->input), 'Auswilderung dokumentiert.', '/statistik');
        if ($response) {
            return $response;
        }
        $this->view->assign('animals', $this->model('animal')->choices());
        $this->view->assign('today', $model->today());
        return $this->render('release', 'Tier auswildern');
    }

    public function statisticsAction(): HttpResponse
    {
        $model = $this->model('release');
        $today = new DateTimeImmutable($model->today());
        $from = $this->parameter('von') ?: $today->modify('-90 days')->format('Y-m-d');
        $to = $this->parameter('bis') ?: $today->format('Y-m-d');
        $art = $this->parameter('art');
        $rows = [];
        if (!$this->validDate($from) || !$this->validDate($to) || $from > $to) {
            $this->view->assign('error', 'Bitte den Zeitraum prüfen.');
        } elseif (!preg_match("/^[A-Za-z0-9 '=]{0,32}$/D", $art)) {
            $this->view->assign('error', 'Unbekannte Tierart.');
        } else {
            $rows = $model->history($from, $to, $art);
        }
        $this->view->assign('from', $from);
        $this->view->assign('to', $to);
        $this->view->assign('selected', $art);
        $this->view->assign('species', $this->model('animal')->species());
        $this->view->assign('rows', $rows);
        $this->view->assign('summary', $model->summary($rows));
        return $this->render('statistics', 'Auswilderungsstatistik');
    }

    private function validDate(string $value): bool
    {
        if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts)) {
            return false;
        }
        return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }
}
