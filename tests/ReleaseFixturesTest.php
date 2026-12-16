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
        self::assertSame(array_sum(array_map(static fn (array $group): int => count($group['items']), $data['groups'])), $data['total']);
    }

    public function testTemporalBoundariesAreExclusiveCompleteAndDeterministic(): void
    {
        $events = [
            $this->event('today-b', '2026-12-18'), $this->event('today-a', '2026-12-18'),
            $this->event('tomorrow', '2026-12-19'), $this->event('sunday', '2026-12-20'),
            $this->event('next-week', '2026-12-21'), $this->event('recent', '2026-12-17'),
            $this->event('recent-boundary', '2026-12-11'), $this->event('too-old', '2026-12-10'),
            $this->event('invalid', '2026-02-30'), $this->event('malformed', 20261218),
            $this->event('watched', '2026-12-17', true), $this->event('unknown', null, false, 'unknown'),
        ];
        $groups = array_column((new ReleaseFixtures())->groupEvents($events), 'items', 'key');

        self::assertSame(['today-a', 'today-b'], array_column($groups['today'], 'id'));
        self::assertSame(['tomorrow'], array_column($groups['tomorrow'], 'id'));
        self::assertSame(['sunday'], array_column($groups['week'], 'id'));
        self::assertSame(['next-week'], array_column($groups['soon'], 'id'));
        self::assertSame(['recent', 'recent-boundary'], array_column($groups['recent'], 'id'));
        self::assertSame(['unknown'], array_column($groups['unknown'], 'id'));

        $visible = [];
        foreach ($groups as $items) {
            array_push($visible, ...array_column($items, 'id'));
        }
        self::assertSame($visible, array_values(array_unique($visible)));
        foreach (['too-old', 'invalid', 'malformed', 'watched'] as $excluded) {
            self::assertNotContains($excluded, $visible);
        }
    }

    public function testDateValidationRejectsMalformedValuesWithoutThrowing(): void
    {
        foreach (['2026-12-18', '2024-02-29'] as $valid) {
            self::assertTrue(ReleaseFixtures::validDate($valid));
        }
        foreach (['2026-02-30', '19/12/2026', '2026-1-01', '2026-01-01x', '', null, [], 20261218] as $invalid) {
            self::assertFalse(ReleaseFixtures::validDate($invalid));
        }
        self::assertSame([], (new ReleaseFixtures())->groupEvents([$this->event('x', '2026-12-18')], 'invalid'));
    }

    public function testMovieProjectionUsesStructuredDateCollectionAndWatchState(): void
    {
        $fixture = new ReleaseFixtures();
        $today = $fixture->projectMedia($this->movie('today', '2026-12-18'));
        self::assertSame('today', $fixture->groupEvents($today)[0]['key']);
        self::assertSame('available', $today[0]['status']);

        self::assertSame([], $fixture->groupEvents($fixture->projectMedia($this->movie('watched', '2026-12-17', true))));
        self::assertSame([], $fixture->groupEvents($fixture->projectMedia($this->movie('old', '2020-01-01'))));
        self::assertSame('week', $fixture->groupEvents($fixture->projectMedia($this->movie('future', '2026-12-20')))[0]['key']);
        self::assertSame([], $fixture->projectMedia($this->movie('outside', '2026-12-18', false, false)));
    }

    public function testCoincidentSeasonPremierePreservesEpisodeWatchState(): void
    {
        $fixture = new ReleaseFixtures();
        $watched = $fixture->projectMedia($this->series('watched', '2026-12-18', '2026-12-18', true));
        self::assertCount(1, $watched);
        self::assertSame('season:watched:1', $watched[0]['id']);
        self::assertTrue($watched[0]['watched']);
        self::assertSame([], $fixture->groupEvents($watched));

        $pending = $fixture->projectMedia($this->series('pending', '2026-12-18', '2026-12-18', false));
        self::assertCount(1, $pending);
        self::assertSame('today', $fixture->groupEvents($pending)[0]['key']);

        $different = $fixture->projectMedia($this->series('different', '2026-12-18', '2026-12-19', false));
        self::assertCount(2, $different);
        self::assertSame(['season:different:1', 'episode:different-e1'], array_column($different, 'id'));

        $unknown = $fixture->projectMedia($this->series('unknown-date', '2026-12-22', null, false));
        self::assertCount(2, $unknown);
        self::assertSame(['soon', 'unknown'], array_column($fixture->groupEvents($unknown), 'key'));
    }

    public function testScenarioFiltersAndVisibleCountsUseOnlyGroupedEvents(): void
    {
        $fixture = new ReleaseFixtures();
        self::assertSame([], $fixture->forScenario('novo')['groups']);
        self::assertFalse($fixture->forScenario('novo')['hasPersonalEvents']);
        $upToDateKeys = array_column($fixture->forScenario('em-dia')['groups'], 'key');
        self::assertNotContains('today', $upToDateKeys);
        self::assertNotContains('recent', $upToDateKeys);
        self::assertContains('soon', $upToDateKeys);

        $synthetic = new ReleaseFixtures(null, [$this->series('only-series', '2026-12-18', '2026-12-18', false)]);
        $filtered = $synthetic->forScenario('ativo', 'filmes');
        self::assertTrue($filtered['hasPersonalEvents']);
        self::assertSame(1, $filtered['unfilteredTotal']);
        self::assertSame(0, $filtered['total']);
        self::assertSame([], $filtered['groups']);
    }

    public function testHomeUsesChronologicalTopThreeAndCountsRemainder(): void
    {
        $home = (new ReleaseFixtures())->homeFuture('ativo');
        self::assertSame(['mare-de-vidro', 'sinal-de-inverno', 'kintsugi-sete'], array_column($home['items'], 'id'));
        self::assertSame(1, $home['moreCount']);
    }

    /** @return array<string, mixed> */
    private function event(string $id, mixed $dateIso, bool $watched = false, string $status = 'available'): array
    {
        return ['id' => $id, 'dateIso' => $dateIso, 'status' => $status, 'watched' => $watched];
    }

    /** @return array<string, mixed> */
    private function movie(string $id, ?string $dateIso, bool $watched = false, bool $inCollection = true): array
    {
        return ['id'=>$id,'title'=>$id,'type'=>'Filme','year'=>'2026','image'=>null,'inCollection'=>$inCollection,'watched'=>$watched,'releaseState'=>$dateIso === null ? 'unknown' : ($dateIso > ReleaseFixtures::REFERENCE_DATE ? 'future' : 'released'),'releaseDateIso'=>$dateIso,'seasons'=>[]];
    }

    /** @return array<string, mixed> */
    private function series(string $id, ?string $seasonDate, ?string $episodeDate, bool $watched): array
    {
        return ['id'=>$id,'title'=>$id,'type'=>'Série','year'=>'2026','image'=>null,'inCollection'=>true,'watched'=>false,'releaseState'=>'released','seasons'=>[[
            'number'=>1,'releaseDateIso'=>$seasonDate,'episodes'=>[['id'=>$id . '-e1','number'=>1,'dateIso'=>$episodeDate,'availability'=>$episodeDate === null ? 'unknown' : ($episodeDate > ReleaseFixtures::REFERENCE_DATE ? 'future' : 'available'),'watched'=>$watched]],
        ]]];
    }
}
