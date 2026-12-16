<?php

declare(strict_types=1);

namespace App\Prototype;

final class ReleaseFixtures
{
    public const REFERENCE_DATE = '2026-12-18';
    public const TYPES = ['todos' => 'Todos', 'filmes' => 'Filmes', 'series' => 'Séries', 'animes' => 'Animes'];

    public function __construct(private readonly MediaDetailsFixtures $mediaFixtures = new MediaDetailsFixtures())
    {
    }

    /** @return array<string, mixed> */
    public function forScenario(string $scenario, string $type = 'todos'): array
    {
        $type = isset(self::TYPES[$type]) ? $type : 'todos';
        $events = array_values(array_filter($this->events($scenario), static fn (array $event): bool => $type === 'todos' || $event['typeKey'] === $type));
        $groups = $this->groupEvents($events);

        return ['type' => $type, 'types' => self::TYPES, 'events' => $events, 'groups' => $groups, 'total' => count($events)];
    }

    /** @param list<array<string, mixed>> $events @return list<array{key:string,title:string,items:list<array<string,mixed>>}> */
    public function groupEvents(array $events, string $referenceDate = self::REFERENCE_DATE): array
    {
        if (!self::validDate($referenceDate)) {
            return [];
        }
        $reference = new \DateTimeImmutable($referenceDate);
        $tomorrow = $reference->modify('+1 day');
        $weekEnd = $reference->modify('sunday this week');
        $recentStart = $reference->modify('-7 days');
        $buckets = ['today' => [], 'tomorrow' => [], 'week' => [], 'soon' => [], 'recent' => [], 'unknown' => []];

        foreach ($events as $event) {
            $dateIso = $event['dateIso'] ?? null;
            if ($dateIso === null) {
                if (($event['status'] ?? null) === 'unknown') {
                    $buckets['unknown'][] = $event;
                }
                continue;
            }
            if (!self::validDate($dateIso)) {
                continue;
            }
            $date = new \DateTimeImmutable($dateIso);
            if ($date == $reference && !$event['watched']) {
                $buckets['today'][] = $event;
            } elseif ($date == $tomorrow) {
                $buckets['tomorrow'][] = $event;
            } elseif ($date > $tomorrow && $date <= $weekEnd) {
                $buckets['week'][] = $event;
            } elseif ($date > $weekEnd) {
                $buckets['soon'][] = $event;
            } elseif ($date < $reference && $date >= $recentStart && !$event['watched']) {
                $buckets['recent'][] = $event;
            }
        }

        foreach ($buckets as $key => &$items) {
            usort($items, static function (array $a, array $b) use ($key): int {
                $dateOrder = ($a['dateIso'] ?? '') <=> ($b['dateIso'] ?? '');
                if ($key === 'recent') {
                    $dateOrder *= -1;
                }
                return $dateOrder ?: ($a['id'] <=> $b['id']);
            });
        }
        unset($items);

        $labels = ['today' => 'Hoje', 'tomorrow' => 'Amanhã', 'week' => 'Nesta semana', 'soon' => 'Em breve', 'recent' => 'Disponíveis recentemente', 'unknown' => 'Sem data confirmada'];
        $groups = [];
        foreach ($labels as $key => $title) {
            if ($buckets[$key] !== []) {
                $groups[] = ['key' => $key, 'title' => $title, 'items' => $buckets[$key]];
            }
        }
        return $groups;
    }

    /** @return array{items:list<array<string,mixed>>,moreCount:int} */
    public function homeFuture(string $scenario): array
    {
        $items = [];
        foreach ($this->forScenario($scenario)['groups'] as $group) {
            if (in_array($group['key'], ['tomorrow', 'week', 'soon'], true)) {
                array_push($items, ...$group['items']);
            }
        }
        usort($items, static fn (array $a, array $b): int => $a['dateIso'] <=> $b['dateIso'] ?: $a['id'] <=> $b['id']);
        $items = array_map(static function (array $event): array {
            $event['eventId'] = $event['id'];
            $event['id'] = $event['mediaId'];
            return $event;
        }, $items);
        return ['items' => array_slice($items, 0, 3), 'moreCount' => max(0, count($items) - 3)];
    }

    /** @return list<array<string, mixed>> */
    public function homeRecent(string $scenario): array
    {
        $recent = [];
        foreach ($this->forScenario($scenario)['groups'] as $group) {
            if ($group['key'] !== 'recent') {
                continue;
            }
            foreach ($group['items'] as $event) {
                $recent[$event['mediaId']] ??= [
                    'id' => $event['mediaId'], 'title' => $event['title'], 'type' => $event['type'],
                    'year' => $event['year'], 'image' => $event['image'],
                    'context' => 'Disponível desde ' . $event['dateLabel'], 'contextDate' => $event['dateIso'],
                ];
            }
        }
        return array_values($recent);
    }

    public static function validDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    /** @return list<array<string, mixed>> */
    private function events(string $scenario): array
    {
        $events = [];
        foreach ($this->mediaFixtures->ids() as $mediaId) {
            $media = $this->mediaFixtures->forId($mediaId, $scenario);
            if (!$media['inCollection']) {
                continue;
            }
            $typeKey = match ($media['type']) { 'Filme' => 'filmes', 'Anime' => 'animes', default => 'series' };
            $base = ['mediaId' => $mediaId, 'title' => $media['title'], 'type' => $media['type'], 'typeKey' => $typeKey, 'year' => $media['year'], 'image' => $media['image']];
            if ($media['type'] === 'Filme' && ($media['releaseState'] === 'future' || $media['releaseState'] === 'unknown')) {
                $events[] = $this->event($base, 'movie:' . $mediaId . ':premiere', 'Estreia', $media['releaseDateIso'] ?? null, $media['releaseState'], $media['watched']);
            }
            if ($media['type'] !== 'Filme' && $media['releaseState'] === 'unknown' && $media['seasons'] === []) {
                $events[] = $this->event($base, 'title:' . $mediaId . ':premiere', 'Estreia não confirmada', null, 'unknown', false);
            }
            foreach ($media['seasons'] as $season) {
                $seasonDate = $season['releaseDateIso'] ?? null;
                if ($seasonDate !== null) {
                    $events[] = $this->event($base, 'season:' . $mediaId . ':' . $season['number'], 'Temporada ' . $season['number'], $seasonDate, 'future', false);
                }
                foreach ($season['episodes'] as $episode) {
                    if ($episode['number'] === 1 && $episode['dateIso'] !== null && $episode['dateIso'] === $seasonDate) {
                        continue;
                    }
                    if (!in_array($episode['availability'], ['available', 'future', 'unknown'], true)) {
                        continue;
                    }
                    $events[] = $this->event(
                        $base,
                        'episode:' . $episode['id'],
                        sprintf('T%d · Episódio %d', $season['number'], $episode['number']),
                        $episode['dateIso'],
                        $episode['availability'],
                        $episode['watched'],
                    );
                }
            }
        }
        return $events;
    }

    /** @param array<string, mixed> $base @return array<string, mixed> */
    private function event(array $base, string $id, string $detail, ?string $dateIso, string $status, bool $watched): array
    {
        return [...$base, 'id' => $id, 'detail' => $detail, 'dateIso' => $dateIso,
            'dateLabel' => $dateIso !== null && self::validDate($dateIso) ? $this->dateLabel($dateIso) : null,
            'status' => $status, 'statusLabel' => $status === 'unknown' ? 'Data a confirmar' : ($status === 'available' ? 'Disponível' : 'Programado'), 'watched' => $watched];
    }

    private function dateLabel(string $dateIso): string
    {
        $months = [1=>'jan',2=>'fev',3=>'mar',4=>'abr',5=>'mai',6=>'jun',7=>'jul',8=>'ago',9=>'set',10=>'out',11=>'nov',12=>'dez'];
        $date = new \DateTimeImmutable($dateIso);
        return $date->format('d') . ' ' . $months[(int) $date->format('n')];
    }
}
