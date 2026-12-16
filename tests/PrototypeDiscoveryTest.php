<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\Request;
use App\Core\View;
use PHPUnit\Framework\TestCase;

final class PrototypeDiscoveryTest extends TestCase
{
    public function testDefaultPagePrioritizesSearchAndFourDiscoverySections(): void
    {
        $body = $this->render(['cenario' => 'ativo']);
        self::assertStringContainsString('role="search"', $body);
        self::assertStringContainsString('Buscar por título', $body);
        self::assertStringNotContainsString('Encontre sua próxima história.', $body);
        foreach (['Em alta', 'Filmes', 'Séries', 'Animes'] as $heading) {
            self::assertStringContainsString('>' . $heading . '</h2>', $body);
        }
        self::assertSame(12, substr_count($body, 'class="prototype-poster-card"'));
    }

    public function testCombinedFiltersReturnContextualGridAndPreserveScenario(): void
    {
        $body = $this->render(['cenario'=>'novo','q'=>'sinal','tipo'=>'series','genero'=>'misterio','ano'=>'2025','ordem'=>'recentes']);
        self::assertStringContainsString('1 resultado', $body);
        self::assertStringContainsString('Sinal de Inverno', $body);
        self::assertStringContainsString('/prototipo/titulo/sinal-de-inverno?cenario=novo', $body);
        self::assertStringContainsString('name="genero" value="misterio"', $body);
    }

    public function testInvalidArrayQueryIsNotReflectedAndShowsFeedback(): void
    {
        $body = $this->render(['cenario'=>'ativo','q'=>['<script>alert(1)</script>']]);
        self::assertStringContainsString('Use um texto válido para pesquisar.', $body);
        self::assertStringNotContainsString('alert(1)', $body);
    }

    public function testOrderAloneRendersTheFullCatalogueInTheSharedLibraryGrid(): void
    {
        $body = $this->render(['cenario'=>'ativo','ordem'=>'recentes']);
        self::assertStringContainsString('12 resultados', $body);
        self::assertStringContainsString('Ano de lançamento — mais recentes', $body);
        self::assertStringContainsString('class="prototype-library-grid"', $body);
        self::assertStringNotContainsString('class="prototype-poster-grid"', $body);
    }

    /** @param array<string,mixed> $query */
    private function render(array $query): string
    {
        return (new PrototypeController(new Request(queryParams: $query), new View(dirname(__DIR__) . '/resources/views')))->explore()->body();
    }
}
