<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\DiscoveryFixtures;
use PHPUnit\Framework\TestCase;

final class DiscoveryFixturesTest extends TestCase
{
    public function testDiscoveryUsesEveryCatalogueTitleOnce(): void
    {
        $data = (new DiscoveryFixtures())->search('ativo', null, null, null, null, null);
        $ids = [];
        foreach ($data['sections'] as $section) {
            array_push($ids, ...array_column($section['items'], 'id'));
        }
        self::assertTrue($data['isDiscovery']);
        self::assertCount(12, $ids);
        self::assertCount(12, array_unique($ids));
    }

    public function testSearchIsPartialAccentInsensitiveAndWhitespaceNormalized(): void
    {
        $fixture = new DiscoveryFixtures();
        $accentless = $fixture->search('ativo', '  mare   de ', 'todos', 'todos', 'todos', 'titulo');
        self::assertSame('mare de', $accentless['query']);
        self::assertSame(['mare-de-vidro'], array_column($accentless['results'], 'id'));

        $combined = $fixture->search('ativo', '', 'series', 'misterio', '2025', 'recentes');
        self::assertSame(['sinal-de-inverno'], array_column($combined['results'], 'id'));
    }

    public function testInvalidQueriesAreRejectedWithoutReflection(): void
    {
        $fixture = new DiscoveryFixtures();
        self::assertNotNull($fixture->search('ativo', ['mare'], null, null, null, null)['queryError']);
        self::assertNotNull($fixture->search('ativo', "a\0b", null, null, null, null)['queryError']);
        self::assertNotNull($fixture->search('ativo', 'x', null, null, null, null)['queryError']);
        self::assertNotNull($fixture->search('ativo', str_repeat('a', 121), null, null, null, null)['queryError']);
    }

    public function testInvalidFiltersFallBackToStableDefaults(): void
    {
        $data = (new DiscoveryFixtures())->search('ativo', '', '<x>', ['series'], '1900', 'random');
        self::assertSame('todos', $data['type']);
        self::assertSame('todos', $data['genre']);
        self::assertSame('todos', $data['year']);
        self::assertSame('titulo', $data['order']);
    }

    public function testNonDefaultOrderAloneShowsTheWholeSortedCatalogue(): void
    {
        $data = (new DiscoveryFixtures())->search('ativo', '', 'todos', 'todos', 'todos', 'recentes');

        self::assertFalse($data['isDiscovery']);
        self::assertSame('Ano de lançamento — mais recentes', $data['orders']['recentes']);
        self::assertCount(12, $data['results']);
        $years = array_column($data['results'], 'year');
        $sorted = $years;
        rsort($sorted, SORT_STRING);
        self::assertSame($sorted, $years);
    }
}
