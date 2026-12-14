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

        self::assertCount(10, $ids);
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
}
