<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\HistoryFixtures;
use PHPUnit\Framework\TestCase;

final class HistoryFixturesTest extends TestCase
{
    public function testRealScenariosProjectExactRecordsAndKnownMinutes(): void
    {
        $fixtures = new HistoryFixtures();
        $active = $fixtures->forScenario('ativo');
        $upToDate = $fixtures->forScenario('em-dia');
        $new = $fixtures->forScenario('novo');

        self::assertSame(12, $active['total']);
        self::assertSame(17, $upToDate['total']);
        self::assertSame(0, $new['total']);
        self::assertSame(597, array_sum(array_column($active['items'], 'durationMinutes')));
        self::assertSame(817, array_sum(array_column($upToDate['items'], 'durationMinutes')));
        self::assertCount(12, array_unique(array_column($active['items'], 'id')));
        self::assertSame('episode:orbita-nove-t2e4', $active['items'][0]['id']);
        self::assertSame('Ontem', $active['groups'][0]['title']);
    }

    public function testOnlyEligibleWatchedMoviesAndEpisodesBecomeRecords(): void
    {
        $media = [
            $this->movie('released', 'released', true, '2026-12-01', 90),
            $this->movie('unwatched', 'released', false, '2026-12-01', 90),
            $this->movie('future', 'future', true, '2026-12-20', 90),
            $this->movie('unknown', 'unknown', true, null, null),
            $this->series('series', 'Série', [
                $this->episode('available-watched', 'available', true, '2026-12-10', 42, '2026-12-11'),
                $this->episode('available-unwatched', 'available', false, '2026-12-10', 42, null),
                $this->episode('future-watched', 'future', true, '2026-12-20', 42, null),
                $this->episode('unknown-watched', 'unknown', true, null, null, null),
            ]),
        ];
        $items = (new HistoryFixtures(mediaOverride: $media))->records('ativo');

        self::assertSame(['movie:released', 'episode:available-watched'], array_column($items, 'id'));
    }

    public function testInvalidFutureAndPremiereEarlierDatesBecomeUnknownWithoutLosingRecords(): void
    {
        $media = [
            $this->movie('future-date', 'released', true, '2026-01-01', 80, '2026-12-19'),
            $this->movie('early-date', 'released', true, '2026-12-10', 80, '2026-12-09'),
            $this->movie('malformed-date', 'released', true, '2026-01-01', 80, '2026-02-31'),
        ];
        $history = (new HistoryFixtures(mediaOverride: $media))->forScenario('ativo');

        self::assertSame(3, $history['total']);
        self::assertSame([null, null, null], array_column($history['items'], 'watchedOn'));
        self::assertSame('Data assistida não informada', $history['groups'][0]['title']);
    }

    public function testDurationNormalizationAndFormattingAreStrict(): void
    {
        self::assertSame(99, HistoryFixtures::normalizeDuration(99));
        self::assertNull(HistoryFixtures::normalizeDuration(0));
        self::assertNull(HistoryFixtures::normalizeDuration(-1));
        self::assertNull(HistoryFixtures::normalizeDuration('48'));
        self::assertNull(HistoryFixtures::normalizeDuration(65536));
        self::assertSame('1 h 39 min', HistoryFixtures::formatDuration(99));
        self::assertSame('48 min', HistoryFixtures::formatDuration(48));
        self::assertSame('2 h', HistoryFixtures::formatDuration(120));
        self::assertSame('Duração não informada', HistoryFixtures::formatDuration(null));
    }

    public function testAccumulatedDurationFormattingDoesNotUseIndividualLimit(): void
    {
        self::assertSame('0 min', HistoryFixtures::formatAccumulatedDuration(0));
        self::assertSame('48 min', HistoryFixtures::formatAccumulatedDuration(48));
        self::assertSame('9 h 57 min', HistoryFixtures::formatAccumulatedDuration(597));
        self::assertSame('13 h 37 min', HistoryFixtures::formatAccumulatedDuration(817));
        self::assertSame('1000 h', HistoryFixtures::formatAccumulatedDuration(60000));
        self::assertSame('1100 h', HistoryFixtures::formatAccumulatedDuration(66000));
        self::assertSame('2000 h 1 min', HistoryFixtures::formatAccumulatedDuration(120001));
    }

    public function testFiltersSeparateSeriesAndAnimeAndKeepDeterministicTies(): void
    {
        $fixtures = new HistoryFixtures();
        $series = $fixtures->forScenario('ativo', 'series');
        $anime = $fixtures->forScenario('ativo', 'animes');
        $invalid = $fixtures->forScenario('ativo', 'invalido');

        self::assertSame(10, $series['total']);
        self::assertSame(1, $anime['total']);
        self::assertNotContains('Anime', array_column($series['items'], 'type'));
        self::assertSame('todos', $invalid['type']);
        self::assertSame(12, $invalid['total']);
        self::assertSame(array_values($series['items']), $series['items']);
    }

    /** @return array<string, mixed> */
    private function movie(string $id, string $state, bool $watched, ?string $releaseDate, mixed $duration, mixed $watchedAt = '2026-12-18'): array
    {
        return ['id'=>$id,'title'=>$id,'type'=>'Filme','year'=>'2026','image'=>null,'releaseState'=>$state,'releaseDateIso'=>$releaseDate,'watched'=>$watched,'watchedAtIso'=>$watchedAt,'durationMinutes'=>$duration,'seasons'=>[]];
    }

    /** @param list<array<string,mixed>> $episodes @return array<string,mixed> */
    private function series(string $id, string $type, array $episodes): array
    {
        return ['id'=>$id,'title'=>$id,'type'=>$type,'year'=>'2026','image'=>null,'releaseState'=>'released','watched'=>false,'seasons'=>[['number'=>1,'episodes'=>$episodes]]];
    }

    /** @return array<string,mixed> */
    private function episode(string $id, string $availability, bool $watched, ?string $date, mixed $duration, mixed $watchedAt): array
    {
        return ['id'=>$id,'number'=>1,'title'=>$id,'availability'=>$availability,'watched'=>$watched,'dateIso'=>$date,'durationMinutes'=>$duration,'watchedAtIso'=>$watchedAt];
    }
}
