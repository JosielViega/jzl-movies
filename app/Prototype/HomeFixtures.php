<?php

declare(strict_types=1);

namespace App\Prototype;

final class HomeFixtures
{
    public const REFERENCE_DATE = '2026-12-18';
    public const REFERENCE_DATE_LABEL = '18 de dezembro de 2026';

    private readonly MediaDetailsFixtures $mediaFixtures;
    private readonly LibraryFixtures $libraryFixtures;

    public function __construct(?MediaDetailsFixtures $mediaFixtures = null, ?LibraryFixtures $libraryFixtures = null)
    {
        $this->mediaFixtures = $mediaFixtures ?? new MediaDetailsFixtures();
        $this->libraryFixtures = $libraryFixtures ?? new LibraryFixtures($this->mediaFixtures);
    }

    /** @return array<string, mixed> */
    public function forScenario(string $scenario): array
    {
        $watching = $scenario === 'ativo' ? $this->watching($scenario) : [];
        $editorial = [
            'trending' => $this->trending(),
            'explore' => $this->explore(),
        ];

        return match ($scenario) {
            'novo' => [
                ...$editorial,
                'watching' => [],
                'watchingMoreCount' => 0,
                'watchlist' => [],
                'releases' => [],
                'recent' => [],
            ],
            'em-dia' => [
                ...$editorial,
                'watching' => [],
                'watchingMoreCount' => 0,
                'watchlist' => $this->watchlist($scenario),
                'releases' => $this->releases($scenario),
                'recent' => [],
            ],
            default => [
                ...$editorial,
                'watching' => array_slice($watching, 0, 3),
                'watchingMoreCount' => max(0, count($watching) - 3),
                'watchlist' => $this->watchlist($scenario),
                'releases' => $this->releases($scenario),
                'recent' => $this->recent($scenario),
            ],
        };
    }

    /** @return list<array<string, int|string>> */
    private function watching(string $scenario): array
    {
        $watching = [];
        $items = $this->libraryFixtures->forScenario($scenario, 'assistindo', 'todos', 'atividade')['items'];

        foreach ($items as $item) {
            $media = $this->mediaFixtures->forId($item['id'], $scenario);
            $progress = $media['progress'];
            if ($progress['nextId'] === null) {
                continue;
            }

            $watching[] = [
                'id' => $media['id'],
                'title' => $media['title'],
                'episode' => sprintf('Temporada %d · Episódio %d', $progress['nextSeason'], $progress['nextEpisode']),
                'next' => $progress['nextTitle'],
                'progress' => $progress['percent'],
                'nextProgress' => $progress['afterPercent'],
                'image' => $media['backdrop'],
            ];
        }

        return $watching;
    }

    /** @return list<array<string, null|string>> */
    private function watchlist(string $scenario): array
    {
        return array_map(
            static fn (array $item): array => [
                'id' => $item['id'],
                'title' => $item['title'],
                'type' => $item['type'],
                'year' => $item['year'],
                'image' => $item['image'],
            ],
            $this->libraryFixtures->forScenario($scenario, 'quero-assistir', 'todos', 'atividade')['items'],
        );
    }

    /** @return list<array<string, null|string>> */
    private function releases(string $scenario): array
    {
        $releases = [
            [
                'id' => 'mare-de-vidro',
                'title' => 'Maré de Vidro',
                'type' => 'Filme',
                'detail' => 'Estreia',
                'dateIso' => '2026-12-20',
                'dateLabel' => '20 dez',
                'image' => '/assets/images/prototype/mare-de-vidro.svg',
            ],
            [
                'id' => 'sinal-de-inverno',
                'title' => 'Sinal de Inverno',
                'type' => 'Série',
                'detail' => 'Temporada 2',
                'dateIso' => '2026-12-22',
                'dateLabel' => '22 dez',
                'image' => '/assets/images/prototype/sinal-de-inverno.svg',
            ],
            [
                'id' => 'orbita-nove',
                'title' => 'Órbita Nove',
                'type' => 'Série',
                'detail' => 'T2 · Episódio 6',
                'dateIso' => '2026-12-24',
                'dateLabel' => '24 dez',
                'image' => null,
            ],
        ];

        return array_values(array_filter(
            $releases,
            fn (array $release): bool => (bool) $this->mediaFixtures->forId($release['id'], $scenario)['inCollection'],
        ));
    }

    /** @return list<array<string, null|string>> */
    private function recent(string $scenario): array
    {
        $recent = [
            [
                'id' => 'kintsugi-sete',
                'title' => 'Kintsugi 7',
                'type' => 'Anime',
                'year' => '2026',
                'image' => '/assets/images/prototype/kintsugi-sete.svg',
                'context' => 'Disponível desde 16 dez',
                'contextDate' => '2026-12-16',
            ],
            [
                'id' => 'sinal-de-inverno',
                'title' => 'Sinal de Inverno',
                'type' => 'Série',
                'year' => '2025',
                'image' => '/assets/images/prototype/sinal-de-inverno.svg',
                'context' => 'Disponível desde 14 dez',
                'contextDate' => '2026-12-14',
            ],
        ];

        return array_values(array_filter($recent, function (array $item) use ($scenario): bool {
            $media = $this->mediaFixtures->forId($item['id'], $scenario);

            return $media['inCollection'] && $media['progress']['nextId'] !== null;
        }));
    }

    /** @return list<array<string, null|string>> */
    private function trending(): array
    {
        return [
            ['id' => 'atlas-vermelho', 'title' => 'Atlas Vermelho', 'type' => 'Série', 'year' => '2026', 'image' => '/assets/images/prototype/atlas-vermelho-backdrop.svg'],
            ['id' => 'jardim-neon', 'title' => 'Jardim Neon', 'type' => 'Série', 'year' => '2026', 'image' => '/assets/images/prototype/jardim-neon-backdrop.svg'],
            ['id' => 'depois-do-sol', 'title' => 'Depois do Sol', 'type' => 'Filme', 'year' => '2024', 'image' => '/assets/images/prototype/depois-do-sol.svg'],
        ];
    }

    /** @return list<array<string, null|string>> */
    private function explore(): array
    {
        return [
            ['id' => 'cidade-suspensa', 'title' => 'Cidade Suspensa', 'type' => 'Série', 'year' => '2026', 'image' => '/assets/images/prototype/cidade-suspensa.svg'],
            ['id' => 'pulsar-azul', 'title' => 'Pulsar Azul', 'type' => 'Anime', 'year' => '2025', 'image' => '/assets/images/prototype/pulsar-azul.svg'],
            ['id' => 'arquivo-fantasma', 'title' => 'Arquivo Fantasma', 'type' => 'Filme', 'year' => '2026', 'image' => null],
        ];
    }
}
