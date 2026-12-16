<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\HistoryFixtures;
use App\Prototype\ProfileFixtures;
use PHPUnit\Framework\TestCase;

final class ProfileFixturesTest extends TestCase
{
    public function testStatisticsAreDerivedExactlyForEveryScenario(): void
    {
        $fixtures = new ProfileFixtures();

        self::assertSame([
            'moviesWatched'=>1,'seriesEpisodesWatched'=>10,'animeEpisodesWatched'=>1,'episodesWatched'=>11,
            'seriesCompleted'=>0,'animeCompleted'=>0,'totalRecords'=>12,'knownMinutes'=>597,
            'knownTimeLabel'=>'9 h 57 min','unknownDurationRecords'=>0,'isPartialTime'=>false,
        ], $fixtures->forScenario('ativo')['statistics']);
        self::assertSame([
            'moviesWatched'=>1,'seriesEpisodesWatched'=>14,'animeEpisodesWatched'=>2,'episodesWatched'=>16,
            'seriesCompleted'=>1,'animeCompleted'=>0,'totalRecords'=>17,'knownMinutes'=>817,
            'knownTimeLabel'=>'13 h 37 min','unknownDurationRecords'=>0,'isPartialTime'=>false,
        ], $fixtures->forScenario('em-dia')['statistics']);
        self::assertSame(0, $fixtures->forScenario('novo')['statistics']['totalRecords']);
        self::assertSame('0 min', $fixtures->forScenario('novo')['statistics']['knownTimeLabel']);
    }

    public function testRecentTitlesAreDeduplicatedAndLimitedToSix(): void
    {
        $recent = (new ProfileFixtures())->forScenario('ativo')['recent'];

        self::assertCount(6, $recent);
        self::assertSame(array_column($recent, 'id'), array_values(array_unique(array_column($recent, 'id'))));
        self::assertSame('orbita-nove', $recent[0]['id']);
    }

    public function testCoverUsesOnlyDistinctLocalImages(): void
    {
        $cover = (new ProfileFixtures())->forScenario('ativo')['coverImages'];

        self::assertLessThanOrEqual(4, count($cover));
        self::assertSame($cover, array_values(array_unique($cover)));
        foreach ($cover as $image) {
            self::assertStringStartsWith('/assets/images/prototype/', $image);
        }
    }

    public function testUnknownDurationMakesTimeExplicitlyPartial(): void
    {
        $media = [[
            'id'=>'synthetic','title'=>'Synthetic','type'=>'Filme','year'=>'2026','image'=>null,
            'releaseState'=>'released','releaseDateIso'=>'2026-01-01','watched'=>true,
            'watchedAtIso'=>'2026-12-18','durationMinutes'=>null,'seasons'=>[],
        ]];
        $profile = new ProfileFixtures(new HistoryFixtures(mediaOverride: $media));
        $statistics = $profile->forScenario('ativo')['statistics'];

        self::assertSame(1, $statistics['totalRecords']);
        self::assertSame(0, $statistics['knownMinutes']);
        self::assertSame(1, $statistics['unknownDurationRecords']);
        self::assertTrue($statistics['isPartialTime']);
    }
}
