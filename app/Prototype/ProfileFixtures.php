<?php

declare(strict_types=1);

namespace App\Prototype;

final class ProfileFixtures
{
    public function __construct(
        private readonly HistoryFixtures $historyFixtures = new HistoryFixtures(),
        private readonly LibraryFixtures $libraryFixtures = new LibraryFixtures(),
    ) {
    }

    /** @return array<string, mixed> */
    public function forScenario(string $scenario): array
    {
        $records = $this->historyFixtures->records($scenario);
        $completed = $this->libraryFixtures->forScenario($scenario, 'assistidos', 'todos', 'atividade')['items'];
        $knownMinutes = array_sum(array_column($records, 'durationMinutes'));
        $unknownDuration = count(array_filter($records, static fn (array $record): bool => $record['durationMinutes'] === null));
        $recent = [];

        foreach ($records as $record) {
            if (isset($recent[$record['mediaId']])) {
                continue;
            }
            $poster = [
                'id' => $record['mediaId'],
                'title' => $record['title'],
                'type' => $record['type'],
                'year' => $record['year'],
                'image' => $record['image'],
            ];
            if ($record['watchedOn'] !== null) {
                $poster['context'] = 'Assistido em ' . (new \DateTimeImmutable($record['watchedOn']))->format('d/m/Y');
                $poster['contextDate'] = $record['watchedOn'];
            }
            $recent[$record['mediaId']] = $poster;
            if (count($recent) === 6) {
                break;
            }
        }

        $recent = array_values($recent);
        $coverImages = [];
        foreach ($recent as $poster) {
            if (is_string($poster['image']) && $poster['image'] !== '') {
                $coverImages[] = $poster['image'];
            }
            if (count($coverImages) === 4) {
                break;
            }
        }

        $seriesEpisodes = count(array_filter($records, static fn (array $record): bool => $record['typeKey'] === 'series'));
        $animeEpisodes = count(array_filter($records, static fn (array $record): bool => $record['typeKey'] === 'animes'));

        return [
            'identity' => [
                'name' => 'Josie Demo',
                'username' => 'josie-demo',
                'initials' => 'JD',
                'followers' => 0,
                'following' => 0,
            ],
            'statistics' => [
                'moviesWatched' => count(array_filter($records, static fn (array $record): bool => $record['typeKey'] === 'filmes')),
                'seriesEpisodesWatched' => $seriesEpisodes,
                'animeEpisodesWatched' => $animeEpisodes,
                'episodesWatched' => $seriesEpisodes + $animeEpisodes,
                'seriesCompleted' => count(array_filter($completed, static fn (array $item): bool => $item['type'] === 'Série')),
                'animeCompleted' => count(array_filter($completed, static fn (array $item): bool => $item['type'] === 'Anime')),
                'totalRecords' => count($records),
                'knownMinutes' => $knownMinutes,
                'knownTimeLabel' => $knownMinutes === 0 ? '0 min' : HistoryFixtures::formatDuration($knownMinutes),
                'unknownDurationRecords' => $unknownDuration,
                'isPartialTime' => $unknownDuration > 0,
            ],
            'recent' => $recent,
            'coverImages' => $coverImages,
        ];
    }
}
