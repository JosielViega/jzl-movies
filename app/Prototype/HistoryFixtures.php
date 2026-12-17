<?php

declare(strict_types=1);

namespace App\Prototype;

final class HistoryFixtures
{
    public const REFERENCE_DATE = '2026-12-18';
    public const TYPES = ['todos' => 'Todos', 'filmes' => 'Filmes', 'series' => 'Séries', 'animes' => 'Animes'];

    /** @param null|list<array<string, mixed>> $mediaOverride */
    public function __construct(
        private readonly MediaDetailsFixtures $mediaFixtures = new MediaDetailsFixtures(),
        private readonly ?array $mediaOverride = null,
    ) {
    }

    /** @return array<string, mixed> */
    public function forScenario(string $scenario, string $type = 'todos'): array
    {
        $type = array_key_exists($type, self::TYPES) ? $type : 'todos';
        $all = $this->records($scenario);
        $items = array_values(array_filter(
            $all,
            static fn (array $record): bool => $type === 'todos' || $record['typeKey'] === $type,
        ));

        return [
            'type' => $type,
            'types' => self::TYPES,
            'items' => $items,
            'groups' => $this->group($items),
            'total' => count($items),
            'unfilteredTotal' => count($all),
            'hasHistory' => $all !== [],
        ];
    }

    /** @return list<array<string, mixed>> */
    public function records(string $scenario): array
    {
        $records = [];
        if ($this->mediaOverride !== null) {
            foreach ($this->mediaOverride as $media) {
                array_push($records, ...$this->projectMedia($media));
            }
        } else {
            foreach ($this->mediaFixtures->ids() as $id) {
                $media = $this->mediaFixtures->forId($id, $scenario);
                if ($media !== null) {
                    array_push($records, ...$this->projectMedia($media));
                }
            }
        }

        usort($records, static function (array $left, array $right): int {
            if ($left['watchedOn'] === null && $right['watchedOn'] !== null) {
                return 1;
            }
            if ($left['watchedOn'] !== null && $right['watchedOn'] === null) {
                return -1;
            }
            return ($right['watchedOn'] <=> $left['watchedOn']) ?: ($left['id'] <=> $right['id']);
        });

        return $records;
    }

    /** @param array<string, mixed> $media @return list<array<string, mixed>> */
    public function projectMedia(array $media): array
    {
        $base = [
            'mediaId' => (string) $media['id'],
            'title' => (string) $media['title'],
            'type' => (string) $media['type'],
            'typeKey' => $this->typeKey((string) $media['type']),
            'year' => (string) $media['year'],
            'image' => $media['image'] ?? null,
        ];

        if (($media['type'] ?? null) === 'Filme') {
            if (($media['releaseState'] ?? null) !== 'released' || ($media['watched'] ?? false) !== true) {
                return [];
            }
            return [[...$base,
                'id' => 'movie:' . $media['id'],
                'entryType' => 'movie',
                'seasonNumber' => null,
                'episodeNumber' => null,
                'episodeTitle' => null,
                'watchedOn' => $this->validWatchedDate($media['watchedAtIso'] ?? null, $media['releaseDateIso'] ?? null),
                'durationMinutes' => self::normalizeDuration($media['durationMinutes'] ?? null),
                'durationLabel' => self::formatDuration($media['durationMinutes'] ?? null),
            ]];
        }

        $records = [];
        foreach (($media['seasons'] ?? []) as $season) {
            foreach (($season['episodes'] ?? []) as $episode) {
                if (($episode['availability'] ?? null) !== 'available' || ($episode['watched'] ?? false) !== true) {
                    continue;
                }
                $duration = self::normalizeDuration($episode['durationMinutes'] ?? null);
                $records[] = [...$base,
                    'id' => 'episode:' . $episode['id'],
                    'entryType' => 'episode',
                    'seasonNumber' => (int) $season['number'],
                    'episodeNumber' => (int) $episode['number'],
                    'episodeTitle' => (string) $episode['title'],
                    'watchedOn' => $this->validWatchedDate($episode['watchedAtIso'] ?? null, $episode['dateIso'] ?? null),
                    'durationMinutes' => $duration,
                    'durationLabel' => self::formatDuration($duration),
                ];
            }
        }
        return $records;
    }

    public static function normalizeDuration(mixed $value): ?int
    {
        return is_int($value) && $value > 0 && $value <= 65535 ? $value : null;
    }

    public static function formatDuration(mixed $value): string
    {
        $minutes = self::normalizeDuration($value);
        if ($minutes === null) {
            return 'Duração não informada';
        }

        return self::formatMinutes($minutes);
    }

    public static function formatAccumulatedDuration(int $minutes): string
    {
        if ($minutes < 0) {
            throw new \InvalidArgumentException('Accumulated duration cannot be negative.');
        }

        return self::formatMinutes($minutes);
    }

    private static function formatMinutes(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes . ' min';
        }
        $hours = intdiv($minutes, 60);
        $remainder = $minutes % 60;
        return $remainder === 0 ? $hours . ' h' : $hours . ' h ' . $remainder . ' min';
    }

    /** @param list<array<string, mixed>> $items @return list<array{key:string,title:string,items:list<array<string,mixed>>}> */
    private function group(array $items): array
    {
        $groups = [];
        foreach ($items as $item) {
            $key = $item['watchedOn'] ?? 'unknown';
            if (!isset($groups[$key])) {
                $groups[$key] = [
                    'key' => $key,
                    'title' => $key === 'unknown' ? 'Data assistida não informada' : $this->dateLabel($key),
                    'items' => [],
                ];
            }
            $groups[$key]['items'][] = $item;
        }
        return array_values($groups);
    }

    private function validWatchedDate(mixed $candidate, mixed $availableOn): ?string
    {
        if (!self::validDate($candidate) || $candidate > self::REFERENCE_DATE) {
            return null;
        }
        if (self::validDate($availableOn) && $candidate < $availableOn) {
            return null;
        }
        return $candidate;
    }

    private static function validDate(mixed $value): bool
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value) !== 1) {
            return false;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function dateLabel(string $date): string
    {
        if ($date === self::REFERENCE_DATE) {
            return 'Hoje';
        }
        if ($date === (new \DateTimeImmutable(self::REFERENCE_DATE))->modify('-1 day')->format('Y-m-d')) {
            return 'Ontem';
        }
        $months = [1=>'janeiro',2=>'fevereiro',3=>'março',4=>'abril',5=>'maio',6=>'junho',7=>'julho',8=>'agosto',9=>'setembro',10=>'outubro',11=>'novembro',12=>'dezembro'];
        $value = new \DateTimeImmutable($date);
        return (int) $value->format('d') . ' de ' . $months[(int) $value->format('n')] . ' de ' . $value->format('Y');
    }

    private function typeKey(string $type): string
    {
        return match ($type) {
            'Filme' => 'filmes',
            'Anime' => 'animes',
            default => 'series',
        };
    }
}
