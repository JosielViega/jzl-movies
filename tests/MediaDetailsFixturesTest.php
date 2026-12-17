<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\HomeFixtures;
use App\Prototype\MediaDetailsFixtures;
use PHPUnit\Framework\TestCase;

final class MediaDetailsFixturesTest extends TestCase
{
    private MediaDetailsFixtures $fixtures;

    protected function setUp(): void
    {
        $this->fixtures = new MediaDetailsFixtures();
    }

    public function testCatalogueContainsEveryTitlePresentedByHomeFixtures(): void
    {
        $ids = $this->fixtures->ids();
        $home = (new HomeFixtures())->forScenario('ativo');

        self::assertCount(12, $ids);
        self::assertSame($ids, array_values(array_unique($ids)));

        foreach (['watching', 'watchlist', 'releases', 'recent', 'trending', 'explore'] as $collection) {
            foreach ($home[$collection] as $item) {
                self::assertContains($item['id'], $ids, $item['title']);
                self::assertNotNull($this->fixtures->forId($item['id'], 'ativo'));
            }
        }
    }

    public function testRequiredMovieSeriesAnimeAndMissingDataExamplesAreStable(): void
    {
        $releasedMovie = $this->fixtures->forId('depois-do-sol', 'ativo');
        $futureMovie = $this->fixtures->forId('mare-de-vidro', 'ativo');
        $series = $this->fixtures->forId('orbita-nove', 'ativo');
        $anime = $this->fixtures->forId('kintsugi-sete', 'ativo');
        $missingImage = $this->fixtures->forId('arquivo-fantasma', 'ativo');

        self::assertSame('released', $releasedMovie['releaseState']);
        self::assertSame('2024-07-18', $releasedMovie['releaseDateIso']);
        self::assertSame('2023-05-12', $this->fixtures->forId('ultimo-fotograma', 'ativo')['releaseDateIso']);
        self::assertSame(107, $releasedMovie['durationMinutes']);
        self::assertSame(99, $this->fixtures->forId('ultimo-fotograma', 'ativo')['durationMinutes']);
        self::assertSame('2026-12-12', $this->fixtures->forId('ultimo-fotograma', 'ativo')['watchedAtIso']);
        self::assertSame('future', $futureMovie['releaseState']);
        self::assertCount(2, $series['seasons']);
        self::assertSame('Anime', $anime['type']);
        self::assertNull($missingImage['image']);
        self::assertSame('unknown', $missingImage['releaseState']);
        self::assertNull($this->fixtures->forId('nao-existe', 'ativo'));
    }

    public function testScenarioStatesRemainLocalAndCoherent(): void
    {
        $newMovie = $this->fixtures->forId('depois-do-sol', 'novo');
        $newSeries = $this->fixtures->forId('orbita-nove', 'novo');
        $upToDate = $this->fixtures->forId('orbita-nove', 'em-dia');
        $releasedMovie = $this->fixtures->forId('depois-do-sol', 'em-dia');

        self::assertFalse($newMovie['inCollection']);
        self::assertFalse($newMovie['watched']);

        foreach ($newSeries['seasons'] as $season) {
            self::assertNotContains(true, array_column($season['episodes'], 'watched'));
        }

        foreach ($upToDate['seasons'] as $season) {
            foreach ($season['episodes'] as $episode) {
                if ($episode['availability'] === 'available') {
                    self::assertTrue($episode['watched'], $episode['id']);
                }
            }
        }

        self::assertFalse($releasedMovie['watched']);

        foreach (['cidade-suspensa', 'pulsar-azul'] as $id) {
            $outsideCollection = $this->fixtures->forId($id, 'em-dia');
            self::assertFalse($outsideCollection['inCollection'], $id);
            foreach ($outsideCollection['seasons'] as $season) {
                self::assertNotContains(true, array_column($season['episodes'], 'watched'), $id);
            }
        }
    }

    public function testEpisodeProgressAndInitialSeasonAreDerivedFromAvailableEpisodes(): void
    {
        $expected = [
            'orbita-nove' => [7, 8, 88, 100, 2, 'orbita-nove-t2e5'],
            'jardim-neon' => [1, 2, 50, 100, 1, 'jardim-neon-t1e8'],
            'atlas-vermelho' => [1, 2, 50, 100, 3, 'atlas-vermelho-t3e2'],
        ];

        foreach ($expected as $id => [$watched, $eligible, $percent, $afterPercent, $initialSeason, $nextId]) {
            $progress = $this->fixtures->forId($id, 'ativo')['progress'];
            self::assertSame($watched, $progress['watched'], $id);
            self::assertSame($eligible, $progress['eligible'], $id);
            self::assertSame($percent, $progress['percent'], $id);
            self::assertSame($afterPercent, $progress['afterPercent'], $id);
            self::assertSame($initialSeason, $progress['initialSeason'], $id);
            self::assertSame($nextId, $progress['nextId'], $id);
        }

        $upToDate = $this->fixtures->forId('orbita-nove', 'em-dia')['progress'];
        self::assertSame(100, $upToDate['percent']);
        self::assertSame(2, $upToDate['initialSeason']);
        self::assertNull($upToDate['nextId']);

        self::assertSame(2, $this->fixtures->forId('sinal-de-inverno', 'ativo')['progress']['eligible']);
        self::assertSame(2, $this->fixtures->forId('kintsugi-sete', 'ativo')['progress']['eligible']);
    }

    public function testRecentEpisodeDateMatchesItsDetailFixture(): void
    {
        $media = $this->fixtures->forId('sinal-de-inverno', 'ativo');
        $episode = $media['seasons'][0]['episodes'][1];

        self::assertSame('sinal-de-inverno-t1e2', $episode['id']);
        self::assertSame('2026-12-14', $episode['dateIso']);
    }

    public function testEpisodeAvailabilityUsesReferenceDateAndCoversUnavailableStates(): void
    {
        $states = [];

        foreach ($this->fixtures->ids() as $id) {
            $media = $this->fixtures->forId($id, 'ativo');
            foreach ($media['seasons'] as $season) {
                foreach ($season['episodes'] as $episode) {
                    $states[] = $episode['availability'];
                    if ($episode['availability'] === 'future') {
                        self::assertGreaterThan(MediaDetailsFixtures::REFERENCE_DATE, $episode['dateIso']);
                    }
                    if ($episode['availability'] === 'unknown') {
                        self::assertNull($episode['dateIso']);
                    }
                }
            }
        }

        self::assertContains('available', $states);
        self::assertContains('future', $states);
        self::assertContains('unknown', $states);
    }

    public function testStructuredDurationsAndWatchedDatesMatchExistingLabels(): void
    {
        $episode = $this->fixtures->forId('orbita-nove', 'ativo')['seasons'][0]['episodes'][0];
        $unknown = $this->fixtures->forId('sinal-de-inverno', 'ativo')['seasons'][1]['episodes'][0];

        self::assertSame('48 min', $episode['duration']);
        self::assertSame(48, $episode['durationMinutes']);
        self::assertSame('2026-10-02', $episode['watchedAtIso']);
        self::assertSame('Duração a confirmar', $unknown['duration']);
        self::assertNull($unknown['durationMinutes']);
        self::assertNull($unknown['watchedAtIso']);
    }

    public function testFarolDeNevoaKeepsUnknownAvailabilityWithoutInventedRelease(): void
    {
        $media = $this->fixtures->forId('farol-de-nevoa', 'ativo');

        self::assertSame('2027', $media['year']);
        self::assertSame('unknown', $media['releaseState']);
        self::assertSame('Disponibilidade não confirmada', $media['releaseLabel']);
        self::assertSame([], $media['seasons']);
        self::assertTrue($media['inCollection']);
        self::assertNull($media['image']);
    }
}
