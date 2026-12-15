<?php

declare(strict_types=1);

namespace App\Prototype;

final class LibraryFixtures
{
    public const CATEGORIES = [
        'quero-assistir' => 'Quero assistir',
        'assistindo' => 'Assistindo',
        'assistidos' => 'Assistidos',
    ];

    public const TYPES = [
        'todos' => 'Todos',
        'filmes' => 'Filmes',
        'series' => 'Séries',
        'animes' => 'Animes',
    ];

    public const ORDERS = [
        'atividade' => 'Última atividade',
        'titulo' => 'Título',
        'adicionados' => 'Adicionados recentemente',
    ];

    public function __construct(private readonly MediaDetailsFixtures $mediaFixtures = new MediaDetailsFixtures())
    {
    }

    /** @return array<string, mixed> */
    public function forScenario(
        string $scenario,
        string $category = 'quero-assistir',
        string $type = 'todos',
        string $order = 'atividade',
    ): array {
        $category = array_key_exists($category, self::CATEGORIES) ? $category : 'quero-assistir';
        $type = array_key_exists($type, self::TYPES) ? $type : 'todos';
        $order = array_key_exists($order, self::ORDERS) ? $order : 'atividade';
        $items = [];

        foreach ($this->mediaFixtures->ids() as $id) {
            $media = $this->mediaFixtures->forId($id, $scenario);
            if ($media === null || !$media['inCollection']) {
                continue;
            }
            $items[] = $this->project($media);
        }

        $counts = array_fill_keys(array_keys(self::CATEGORIES), 0);
        foreach ($items as $item) {
            $counts[$item['category']]++;
        }

        $categoryItems = array_values(array_filter(
            $items,
            static fn (array $item): bool => $item['category'] === $category,
        ));
        $filtered = array_values(array_filter(
            $categoryItems,
            fn (array $item): bool => $type === 'todos' || $this->typeFilter($item['type']) === $type,
        ));
        $this->sort($filtered, $order);

        return [
            'items' => $filtered,
            'allItems' => $items,
            'counts' => $counts,
            'collectionCount' => count($items),
            'categoryCount' => count($categoryItems),
            'category' => $category,
            'type' => $type,
            'order' => $order,
            'categories' => self::CATEGORIES,
            'types' => self::TYPES,
            'orders' => self::ORDERS,
        ];
    }

    /** @param array<string, mixed> $media @return array<string, mixed> */
    public function project(array $media): array
    {
        $category = $this->categoryFor($media);
        $progress = $media['progress'];
        $pending = max(0, $progress['eligible'] - $progress['watched']);
        $isUpToDate = $category === 'assistindo'
            && $progress['eligible'] > 0
            && $progress['watched'] === $progress['eligible'];

        $statusLabel = match ($category) {
            'fora' => 'Fora da Minha Lista',
            'assistidos' => $media['type'] === 'Filme' ? 'Assistido' : 'Concluído',
            'assistindo' => $isUpToDate ? 'Em dia' : $pending . ' ' . ($pending === 1 ? 'episódio pendente' : 'episódios pendentes'),
            default => $media['releaseState'] === 'future' ? 'Lançamento futuro' : 'Quero assistir',
        };

        return [
            'id' => $media['id'],
            'title' => $media['title'],
            'type' => $media['type'],
            'year' => $media['year'],
            'image' => $media['image'],
            'releaseState' => $media['releaseState'],
            'category' => $category,
            'statusLabel' => $statusLabel,
            'isUpToDate' => $isUpToDate,
            'progress' => $progress['percent'],
            'watchedEpisodes' => $progress['watched'],
            'eligibleEpisodes' => $progress['eligible'],
            'pendingEpisodes' => $pending,
            'nextId' => $progress['nextId'],
            'nextTitle' => $progress['nextTitle'],
            'nextSeason' => $progress['nextSeason'],
            'nextEpisode' => $progress['nextEpisode'],
            'addedAt' => $media['addedAt'],
            'activityAt' => $media['activityAt'],
            'storyState' => $media['storyState'],
        ];
    }

    /** @param array<string, mixed> $media */
    public function categoryFor(array $media): string
    {
        if (!$media['inCollection']) {
            return 'fora';
        }

        if ($media['type'] === 'Filme') {
            return $media['watched'] ? 'assistidos' : 'quero-assistir';
        }

        $progress = $media['progress'];
        $knownEpisodes = 0;
        $hasUnavailable = false;
        foreach ($media['seasons'] as $season) {
            foreach ($season['episodes'] as $episode) {
                $knownEpisodes++;
                if (in_array($episode['availability'], ['future', 'unknown'], true)) {
                    $hasUnavailable = true;
                }
            }
        }

        $isCompleted = $media['storyState'] === 'ended'
            && $progress['eligible'] > 0
            && $progress['watched'] === $progress['eligible']
            && !$hasUnavailable;

        if ($isCompleted) {
            return 'assistidos';
        }
        if ($media['storyState'] === 'ended' && $knownEpisodes > 0) {
            return 'assistindo';
        }
        if ($progress['watched'] === 0) {
            return 'quero-assistir';
        }

        return 'assistindo';
    }

    private function typeFilter(string $type): string
    {
        return match ($type) {
            'Filme' => 'filmes',
            'Anime' => 'animes',
            default => 'series',
        };
    }

    /** @param list<array<string, mixed>> $items */
    private function sort(array &$items, string $order): void
    {
        usort($items, function (array $left, array $right) use ($order): int {
            $leftTitle = $this->titleKey($left['title']);
            $rightTitle = $this->titleKey($right['title']);
            $primary = match ($order) {
                'titulo' => $leftTitle <=> $rightTitle,
                'adicionados' => $right['addedAt'] <=> $left['addedAt'],
                default => $right['activityAt'] <=> $left['activityAt'],
            };

            return $primary
                ?: ($leftTitle <=> $rightTitle)
                ?: ($left['id'] <=> $right['id']);
        });
    }

    private function titleKey(string $title): string
    {
        return strtr(mb_strtolower($title), [
            'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a',
            'é' => 'e', 'ê' => 'e', 'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u', 'ç' => 'c',
        ]);
    }
}
