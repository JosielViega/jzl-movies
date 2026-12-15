<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\LibraryFixtures;
use PHPUnit\Framework\TestCase;

final class LibraryFixturesTest extends TestCase
{
    private LibraryFixtures $fixtures;

    protected function setUp(): void
    {
        $this->fixtures = new LibraryFixtures();
    }

    public function testActiveScenarioDerivesExclusiveCategoriesFromMediaState(): void
    {
        $data = $this->fixtures->forScenario('ativo');
        $items = array_column($data['allItems'], null, 'id');

        self::assertSame(9, $data['collectionCount']);
        self::assertSame([
            'quero-assistir' => 3,
            'assistindo' => 5,
            'assistidos' => 1,
        ], $data['counts']);
        self::assertSame('quero-assistir', $items['depois-do-sol']['category']);
        self::assertSame('assistidos', $items['ultimo-fotograma']['category']);
        self::assertSame('quero-assistir', $items['farol-de-nevoa']['category']);
        self::assertSame('assistindo', $items['orbita-nove']['category']);
        self::assertSame('assistindo', $items['atlas-vermelho']['category']);
        self::assertSame('assistindo', $items['kintsugi-sete']['category']);
        self::assertCount(count($items), array_unique(array_column($items, 'id')));
    }

    public function testUpToDateRequiresAnEndedStoryForCompletion(): void
    {
        $data = $this->fixtures->forScenario('em-dia');
        $items = array_column($data['allItems'], null, 'id');

        self::assertSame([
            'quero-assistir' => 3,
            'assistindo' => 4,
            'assistidos' => 2,
        ], $data['counts']);
        self::assertSame('assistidos', $items['atlas-vermelho']['category']);
        self::assertSame('Concluído', $items['atlas-vermelho']['statusLabel']);
        self::assertSame('assistindo', $items['orbita-nove']['category']);
        self::assertTrue($items['orbita-nove']['isUpToDate']);
        self::assertSame('assistindo', $items['sinal-de-inverno']['category']);
        self::assertTrue($items['sinal-de-inverno']['isUpToDate']);
        self::assertSame('quero-assistir', $items['farol-de-nevoa']['category']);
    }

    public function testNewScenarioAndOutsideCollectionProduceNoLibraryItems(): void
    {
        $new = $this->fixtures->forScenario('novo');
        $activeIds = array_column($this->fixtures->forScenario('ativo')['allItems'], 'id');

        self::assertSame(0, $new['collectionCount']);
        self::assertSame([], $new['items']);
        self::assertNotContains('cidade-suspensa', $activeIds);
        self::assertNotContains('pulsar-azul', $activeIds);
        self::assertNotContains('arquivo-fantasma', $activeIds);
    }

    public function testTypeFiltersDoNotMixSeriesAndAnime(): void
    {
        $series = $this->fixtures->forScenario('ativo', 'assistindo', 'series');
        $anime = $this->fixtures->forScenario('ativo', 'assistindo', 'animes');
        $movies = $this->fixtures->forScenario('ativo', 'assistindo', 'filmes');

        self::assertSame(['Série'], array_values(array_unique(array_column($series['items'], 'type'))));
        self::assertSame(['kintsugi-sete'], array_column($anime['items'], 'id'));
        self::assertSame([], $movies['items']);
        self::assertSame(5, $movies['categoryCount']);
        self::assertSame(5, $movies['counts']['assistindo']);
    }

    public function testOrdersAreStableAndUseDeterministicTieBreaks(): void
    {
        $activity = $this->fixtures->forScenario('ativo', 'assistindo', 'todos', 'atividade')['items'];
        $added = $this->fixtures->forScenario('ativo', 'assistindo', 'todos', 'adicionados')['items'];
        $title = $this->fixtures->forScenario('ativo', 'assistindo', 'todos', 'titulo')['items'];

        self::assertSame(['atlas-vermelho', 'jardim-neon', 'orbita-nove'], array_slice(array_column($activity, 'id'), 0, 3));
        self::assertSame('kintsugi-sete', $added[0]['id']);
        self::assertSame('atlas-vermelho', $title[0]['id']);
        self::assertSame($title, $this->fixtures->forScenario('ativo', 'assistindo', 'todos', 'titulo')['items']);
    }

    public function testInvalidProjectionValuesFallBackToDocumentedDefaults(): void
    {
        $data = $this->fixtures->forScenario('ativo', 'invalida', 'invalido', 'invalida');

        self::assertSame('quero-assistir', $data['category']);
        self::assertSame('todos', $data['type']);
        self::assertSame('atividade', $data['order']);
    }
}
