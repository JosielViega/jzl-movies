<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\ReleaseFixtures;
use PHPUnit\Framework\TestCase;

final class ReleaseFixturesTest extends TestCase
{
    public function testActiveGroupsPreserveKnownChronologyAndUnknownDates(): void
    {
        $data = (new ReleaseFixtures())->forScenario('ativo');
        $groups = array_column($data['groups'], 'items', 'key');
        self::assertSame(['atlas-vermelho', 'jardim-neon', 'orbita-nove'], array_column($groups['today'], 'mediaId'));
        self::assertSame(['mare-de-vidro'], array_column($groups['week'], 'mediaId'));
        self::assertSame(['sinal-de-inverno', 'kintsugi-sete', 'orbita-nove'], array_column($groups['soon'], 'mediaId'));
        self::assertSame(['kintsugi-sete', 'sinal-de-inverno'], array_column($groups['recent'], 'mediaId'));
        self::assertContains('farol-de-nevoa', array_column($groups['unknown'], 'mediaId'));
        self::assertContains('sinal-de-inverno', array_column($groups['unknown'], 'mediaId'));
    }

    public function testScenarioAndTypeFiltersUseCollectionAndWatchState(): void
    {
        $fixture = new ReleaseFixtures();
        self::assertSame([], $fixture->forScenario('novo')['groups']);
        $upToDateKeys = array_column($fixture->forScenario('em-dia')['groups'], 'key');
        self::assertNotContains('today', $upToDateKeys);
        self::assertNotContains('recent', $upToDateKeys);
        self::assertContains('soon', $upToDateKeys);
        foreach ($fixture->forScenario('ativo', 'animes')['events'] as $event) {
            self::assertSame('animes', $event['typeKey']);
        }
    }

    public function testDateValidationIsStrictAndGroupingCoversTomorrow(): void
    {
        self::assertTrue(ReleaseFixtures::validDate('2026-12-19'));
        self::assertFalse(ReleaseFixtures::validDate('2026-02-30'));
        self::assertFalse(ReleaseFixtures::validDate('19/12/2026'));
        $event = ['id'=>'synthetic','dateIso'=>'2026-12-19','status'=>'future','watched'=>false];
        $groups = (new ReleaseFixtures())->groupEvents([$event]);
        self::assertSame('tomorrow', $groups[0]['key']);
    }

    public function testHomeUsesChronologicalTopThreeAndCountsRemainder(): void
    {
        $home = (new ReleaseFixtures())->homeFuture('ativo');
        self::assertSame(['mare-de-vidro', 'sinal-de-inverno', 'kintsugi-sete'], array_column($home['items'], 'id'));
        self::assertSame(1, $home['moreCount']);
    }
}
