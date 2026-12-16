<?php

declare(strict_types=1);

namespace Tests;

use App\Prototype\HomeFixtures;
use App\Prototype\MediaDetailsFixtures;
use App\Prototype\ReleaseFixtures;
use PHPUnit\Framework\TestCase;

final class HomeFixturesTest extends TestCase
{
    private HomeFixtures $fixtures;

    protected function setUp(): void
    {
        $this->fixtures = new HomeFixtures();
    }

    public function testUpcomingReleasesAreChronologicalFutureExamples(): void
    {
        $releases = $this->fixtures->forScenario('ativo')['releases'];
        $dates = array_column($releases, 'dateIso');

        self::assertSame($dates, [...$dates]);
        $sortedDates = $dates;
        sort($sortedDates);
        self::assertSame($sortedDates, $dates);

        foreach ($dates as $date) {
            self::assertGreaterThan(HomeFixtures::REFERENCE_DATE, $date);
        }

        self::assertContains('Estreia', array_column($releases, 'detail'));
        self::assertContains('Temporada 2', array_column($releases, 'detail'));
        self::assertContains('T1 · Episódio 3', array_column($releases, 'detail'));
        self::assertSame(1, $this->fixtures->forScenario('ativo')['releaseMoreCount']);
    }

    public function testRecentAvailabilityIsNotFutureAndUsesCurrentFixtures(): void
    {
        $recent = $this->fixtures->forScenario('ativo')['recent'];

        foreach ($recent as $poster) {
            self::assertLessThanOrEqual(HomeFixtures::REFERENCE_DATE, $poster['contextDate']);
        }

        $oldFilms = array_filter(
            $recent,
            static fn (array $poster): bool => $poster['type'] === 'Filme' && $poster['year'] !== '2026',
        );
        self::assertSame([], array_values($oldFilms));
    }

    public function testScenarioCollectionsMatchTheirDemonstrativeState(): void
    {
        $active = $this->fixtures->forScenario('ativo');
        $new = $this->fixtures->forScenario('novo');
        $upToDate = $this->fixtures->forScenario('em-dia');

        self::assertNotEmpty($active['watching']);
        self::assertNotEmpty($active['watchlist']);
        self::assertEmpty($new['watching']);
        self::assertEmpty($new['watchlist']);
        self::assertEmpty($new['releases']);
        self::assertEmpty($new['recent']);
        self::assertEmpty($upToDate['watching']);
        self::assertNotEmpty($upToDate['watchlist']);
        self::assertNotEmpty($upToDate['releases']);
        self::assertEmpty($upToDate['recent']);
    }

    public function testWatchingProgressComesFromDetailEpisodeState(): void
    {
        $watching = $this->fixtures->forScenario('ativo')['watching'];
        $byId = array_column($watching, null, 'id');

        self::assertSame(88, $byId['orbita-nove']['progress']);
        self::assertSame(100, $byId['orbita-nove']['nextProgress']);
        self::assertSame('Temporada 2 · Episódio 5', $byId['orbita-nove']['episode']);
        self::assertSame('A cidade que dorme', $byId['orbita-nove']['next']);

        foreach (['jardim-neon', 'atlas-vermelho'] as $id) {
            self::assertSame(50, $byId[$id]['progress'], $id);
            self::assertSame(100, $byId[$id]['nextProgress'], $id);
        }

        $details = new MediaDetailsFixtures();
        foreach ($byId as $id => $card) {
            $progress = $details->forId($id, 'ativo')['progress'];
            self::assertSame($progress['percent'], $card['progress'], $id);
            self::assertSame($progress['afterPercent'], $card['nextProgress'], $id);
            self::assertSame($progress['nextTitle'], $card['next'], $id);
        }
    }

    public function testPersonalHomeSectionsComeFromTheSharedCollectionProjection(): void
    {
        $active = $this->fixtures->forScenario('ativo');

        self::assertCount(3, $active['watching']);
        self::assertSame(2, $active['watchingMoreCount']);
        self::assertSame(
            ['farol-de-nevoa', 'mare-de-vidro', 'depois-do-sol'],
            array_column($active['watchlist'], 'id'),
        );
        self::assertNotContains('sinal-de-inverno', array_column($active['watchlist'], 'id'));
        self::assertNotContains('kintsugi-sete', array_column($active['watchlist'], 'id'));

        foreach ($active['releases'] as $release) {
            self::assertNotContains($release['id'], ['cidade-suspensa', 'pulsar-azul', 'arquivo-fantasma']);
        }
    }

    public function testEditorialSectionsDoNotDuplicateTitles(): void
    {
        $data = $this->fixtures->forScenario('ativo');
        $trending = array_column($data['trending'], 'title');
        $explore = array_column($data['explore'], 'title');

        self::assertSame([], array_values(array_intersect($trending, $explore)));
    }

    public function testUpToDateHomeStillProjectsRecentUnwatchedMovies(): void
    {
        $movie = ['id'=>'recent-film','title'=>'Recent Film','type'=>'Filme','year'=>'2026','image'=>null,'inCollection'=>true,'watched'=>false,'releaseState'=>'released','releaseDateIso'=>'2026-12-17','seasons'=>[]];
        $fixtures = new HomeFixtures(releaseFixtures: new ReleaseFixtures(null, [$movie]));

        self::assertSame(['recent-film'], array_column($fixtures->forScenario('em-dia')['recent'], 'id'));
    }
}
