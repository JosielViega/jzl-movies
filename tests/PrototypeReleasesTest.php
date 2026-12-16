<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\Request;
use App\Core\View;
use PHPUnit\Framework\TestCase;

final class PrototypeReleasesTest extends TestCase
{
    public function testActiveAgendaRendersChronologicalGroupsAndUnknownWithoutTime(): void
    {
        $body = $this->render(['cenario'=>'ativo']);
        $headings = ['Hoje', 'Nesta semana', 'Em breve', 'Disponíveis recentemente', 'Sem data confirmada'];
        $previous = -1;
        foreach ($headings as $heading) {
            $position = strpos($body, '>' . $heading . '</h2>');
            self::assertNotFalse($position, $heading);
            self::assertGreaterThan($previous, $position, $heading);
            $previous = $position;
        }
        self::assertStringContainsString('datetime="2026-12-20"', $body);
        self::assertStringContainsString('Data a confirmar', $body);
        self::assertStringNotContainsString('datetime=""', $body);
    }

    public function testFiltersAndScenariosRenderPersonalStates(): void
    {
        $anime = $this->render(['cenario'=>'ativo','tipo'=>'animes']);
        self::assertStringContainsString('Kintsugi 7', $anime);
        self::assertStringNotContainsString('Maré de Vidro', $anime);
        self::assertStringContainsString('name="tipo" value="animes"', $anime);

        $new = $this->render(['cenario'=>'novo']);
        self::assertStringContainsString('Sua coleção não tem lançamentos pessoais pertinentes.', $new);
        self::assertStringContainsString('/prototipo/explorar?cenario=novo', $new);

        $upToDate = $this->render(['cenario'=>'em-dia']);
        self::assertStringNotContainsString('>Hoje</h2>', $upToDate);
        self::assertStringContainsString('>Em breve</h2>', $upToDate);
    }

    public function testFilteredEmptyStateClearsTypeAndPreservesScenario(): void
    {
        $media = [[
            'id'=>'only-series','title'=>'Only Series','type'=>'Série','year'=>'2026','image'=>null,
            'inCollection'=>true,'watched'=>false,'releaseState'=>'released','seasons'=>[[
                'number'=>1,'releaseDateIso'=>'2026-12-18','episodes'=>[['id'=>'only-series-e1','number'=>1,'dateIso'=>'2026-12-18','availability'=>'available','watched'=>false]],
            ]],
        ]];
        $releaseFixtures = new \App\Prototype\ReleaseFixtures(null, $media);
        $controller = new PrototypeController(
            new Request(queryParams: ['cenario'=>'em-dia','tipo'=>'filmes']),
            new View(dirname(__DIR__) . '/resources/views'),
            releaseFixtures: $releaseFixtures,
        );
        $body = $controller->releases()->body();

        self::assertStringContainsString('Filtro sem correspondência', $body);
        self::assertStringContainsString('href="/prototipo/lancamentos?cenario=em-dia&amp;tipo=todos">Limpar filtro</a>', $body);
        self::assertStringNotContainsString('Explorar títulos', $body);
    }

    private function render(array $query): string
    {
        return (new PrototypeController(new Request(queryParams: $query), new View(dirname(__DIR__) . '/resources/views')))->releases()->body();
    }
}
