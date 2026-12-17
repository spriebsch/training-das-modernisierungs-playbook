<?php declare(strict_types=1);

namespace spriebsch\wildlife;

use PHPUnit\Framework\TestCase;
use spriebsch\http\FakeHttpRequest as Request;

final class StationTest extends TestCase
{
    private Application $app;
    private FakeSession $session;

    protected function setUp(): void
    {
        $database = new Database(':memory:');
        $database->reset();
        $this->session = new FakeSession();
        $this->app = new Application($database, $this->session);
    }

    public function testReportsAndForms(): void
    {
        foreach (['/' => 'Moos', '/gehege' => 'Flughalle', '/statistik' => 'Isarauen',
                  '/aufnahme' => 'Fundort', '/verlegung' => 'Zielgehege', '/auswilderung' => 'Freilassungsort'] as $path => $text) {
            self::assertStringContainsString($text, $this->page($path));
        }
    }

    public function testAdmissionAndTransfer(): void
    {
        $this->submit('/aufnahme', ['name'=>'Flocke', 'species'=>'IG', 'place'=>'Westpark', 'pen'=>'1', 'reason'=>'Untergewicht']);
        self::assertStringContainsString('Flocke', $this->page('/'));
        $this->submit('/verlegung', ['animal'=>'1', 'pen'=>'2', 'note'=>'Kontrolle']);
        self::assertStringContainsString('Kontrolle', $this->page('/gehege'));
    }

    public function testReleaseUpdatesAllReportsAndCannotBeRepeated(): void
    {
        $data = ['animal'=>'1', 'place'=>'Perlacher Forst'];
        $this->submit('/auswilderung', $data);
        self::assertStringNotContainsString('Moos', $this->page('/'));
        self::assertStringNotContainsString('Moos', $this->page('/gehege'));
        self::assertStringContainsString('Perlacher Forst', $this->page('/statistik'));
        self::assertStringContainsString('Bestand', $this->submit('/auswilderung', $data));
    }

    public function testMissingClearance(): void
    {
        self::assertStringContainsString('Freigabe', $this->submit('/auswilderung', ['animal'=>'2', 'place'=>'Inn']));
        self::assertStringContainsString('Klee', $this->page('/'));
    }

    public function testFullClosedAndUnsuitablePensRejectTransfers(): void
    {
        foreach ([5 => 'nicht verfügbar', 6 => 'nicht verfügbar', 4 => 'ungeeignet', 3 => 'bereits'] as $pen => $error) {
            $response = $this->submit('/verlegung', ['animal'=>'1', 'pen'=>(string) $pen, 'note'=>'Umzug']);
            self::assertStringContainsString($error, $response);
        }
        self::assertStringNotContainsString('Umzug', $this->page('/gehege'));
    }

    public function testHoldAndFirstAllowedDay(): void
    {
        $blocked = $this->submit('/auswilderung', ['animal'=>'3', 'place'=>'Wiese', 'clearance'=>'1']);
        self::assertStringContainsString('Sperrfrist', $blocked);
        $this->submit('/auswilderung', ['animal'=>'6', 'place'=>'Wiese']);
        self::assertStringContainsString('Wiese', $this->page('/statistik'));
        self::assertStringContainsString('Pico', $this->page('/'));
    }

    public function testLifeCycleOfNewArrival(): void
    {
        $this->submit('/aufnahme', ['name'=>'Luna', 'species'=>'TF', 'place'=>'Pasing', 'pen'=>'1', 'reason'=>'Anflug']);
        $this->submit('/verlegung', ['animal'=>'111', 'pen'=>'4', 'note'=>'Flugtraining']);
        self::assertStringContainsString('Flugtraining', $this->page('/gehege'));
        $this->submit('/auswilderung', ['animal'=>'111', 'place'=>'Moosach', 'clearance'=>'1']);
        self::assertStringContainsString('Luna', $this->page('/statistik'));
        self::assertStringNotContainsString('Luna', $this->page('/'));
    }

    public function testReportFilters(): void
    {
        $stock = $this->app->process(Request::get('/', ['suche'=>'Westpark']))->content();
        self::assertStringContainsString('Moos', $stock);
        self::assertStringNotContainsString('Klee', $stock);
        $report = $this->app->process(Request::get('/statistik', ['art'=>'IG']))->content();
        self::assertStringContainsString('3 Auswilderungen', $report);
        $invalid = $this->app->process(Request::get('/statistik', ['von'=>'2025-02-29']))->content();
        self::assertStringContainsString('Zeitraum prüfen', $invalid);
    }

    public function testMissingTokenAndUnknownPage(): void
    {
        self::assertSame(400, $this->app->process(Request::post('/aufnahme'))->responseCode());
        self::assertSame(404, $this->app->process(Request::get('/unbekannt'))->responseCode());
    }

    private function page(string $path): string
    {
        return $this->app->process(Request::get($path))->content();
    }

    private function submit(string $path, array $fields): string
    {
        $this->page($path);
        $fields['token'] = $this->session->get('token');
        return $this->app->process(Request::postWithFormData($path, $fields))->content();
    }
}
