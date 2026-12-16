<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Prototype\HistoryFixtures;
use App\Validation\Validator;
use PHPUnit\Framework\TestCase;

final class PrototypeHistoryTest extends TestCase
{
    public function testHistoryRouteGroupsRecordsAndPreservesProfileNavigation(): void
    {
        $response = $this->dispatch('ativo');
        $body = $response->body();

        self::assertSame(200, $response->status());
        self::assertStringContainsString('<title>Histórico demonstrativo — JZL Movies</title>', $body);
        self::assertStringContainsString('<h1>Histórico</h1>', $body);
        self::assertStringContainsString('Ontem', $body);
        self::assertStringContainsString('Último Fotograma', $body);
        self::assertStringContainsString('href="/prototipo/perfil?cenario=ativo">← Voltar ao Perfil</a>', $body);
        self::assertStringContainsString('href="/prototipo/perfil?cenario=ativo"', $body);
        self::assertStringNotContainsString('href="/prototipo/perfil?cenario=ativo" aria-current="page"', $body);
        self::assertSame(11, substr_count($body, 'class="prototype-history-group"'));
    }

    public function testFiltersAndScenarioSelectorPreserveValidatedValues(): void
    {
        $anime = $this->dispatch('em-dia', ['tipo' => 'animes'])->body();
        $invalid = $this->dispatch('ativo', ['tipo' => ['filmes']])->body();

        self::assertStringContainsString('action="/prototipo/perfil/historico"', $anime);
        self::assertStringContainsString('<option value="em-dia" selected>', $anime);
        self::assertStringContainsString('cenario=em-dia&amp;tipo=animes', $anime);
        self::assertStringContainsString('Kintsugi 7', $anime);
        self::assertStringNotContainsString('Órbita Nove', $anime);
        self::assertStringContainsString('class="is-active" aria-current="page">Todos</a>', $invalid);
        self::assertStringNotContainsString('filmes%5B', $invalid);
    }

    public function testGlobalAndFilteredEmptyStatesAreDistinct(): void
    {
        $global = $this->dispatch('novo')->body();
        $onlySeries = [[
            'id'=>'serie','title'=>'Série','type'=>'Série','year'=>'2026','image'=>null,'releaseState'=>'released',
            'seasons'=>[['number'=>1,'episodes'=>[['id'=>'serie-e1','number'=>1,'title'=>'Piloto','availability'=>'available','watched'=>true,'dateIso'=>'2026-12-01','watchedAtIso'=>'2026-12-02','durationMinutes'=>40]]]],
        ]];
        $request = new Request(queryParams: ['cenario'=>'ativo','tipo'=>'filmes']);
        $controller = new PrototypeController(
            request: $request,
            view: new View(dirname(__DIR__) . '/resources/views'),
            historyFixtures: new HistoryFixtures(mediaOverride: $onlySeries),
        );
        $filtered = $controller->history()->body();

        self::assertStringContainsString('Histórico vazio', $global);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=novo">Explorar títulos</a>', $global);
        self::assertStringContainsString('Filtro sem correspondência', $filtered);
        self::assertStringContainsString('cenario=ativo&amp;tipo=todos', $filtered);
    }

    public function testCardsLinkOnlyToMediaDetailsAndUseLocalAssets(): void
    {
        $body = $this->dispatch('ativo')->body();

        self::assertStringContainsString('/prototipo/titulo/orbita-nove?cenario=ativo', $body);
        self::assertStringContainsString('T2 · E4 — Margem de erro', $body);
        self::assertStringContainsString('1 h 39 min', $body);
        self::assertStringNotContainsString('https://', $body);
        self::assertStringNotContainsString('http://', $body);
        self::assertStringNotContainsString('Remover registro', $body);
        self::assertStringNotContainsString('Corrigir data', $body);
    }

    /** @param array<string,mixed> $query */
    private function dispatch(mixed $scenario, array $query = []): Response
    {
        $request = new Request(queryParams: ['cenario'=>$scenario, ...$query], server: ['REQUEST_METHOD'=>'GET','REQUEST_URI'=>'/prototipo/perfil/historico']);
        $session = new Session(false);
        $app = ['request'=>$request,'view'=>new View(dirname(__DIR__) . '/resources/views'),'session'=>$session,'csrf'=>new Csrf($session),'validator'=>new Validator(),'config'=>['name'=>'JZL Movies'],'router'=>new Router()];
        /** @var Router $router */
        $router = require dirname(__DIR__) . '/routes/web.php';
        return $router->dispatch($request);
    }
}
