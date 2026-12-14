<?php

declare(strict_types=1);

namespace App\Prototype;

final class HomeFixtures
{
    public const REFERENCE_DATE = '2026-12-18';
    public const REFERENCE_DATE_LABEL = '18 de dezembro de 2026';

    /** @return array<string, mixed> */
    public function forScenario(string $scenario): array
    {
        $editorial = [
            'trending' => $this->trending(),
            'explore' => $this->explore(),
        ];

        return match ($scenario) {
            'novo' => [
                ...$editorial,
                'watching' => [],
                'watchlist' => [],
                'releases' => [],
                'recent' => [],
            ],
            'em-dia' => [
                ...$editorial,
                'watching' => [],
                'watchlist' => $this->watchlist(),
                'releases' => $this->releases(),
                'recent' => [],
            ],
            default => [
                ...$editorial,
                'watching' => $this->watching(),
                'watchlist' => $this->watchlist(),
                'releases' => $this->releases(),
                'recent' => $this->recent(),
            ],
        };
    }

    /** @return list<array<string, int|string>> */
    private function watching(): array
    {
        return [
            [
                'id' => 'orbita-nove',
                'title' => 'Órbita Nove',
                'episode' => 'Temporada 2 · Episódio 5',
                'next' => 'A cidade que dorme',
                'progress' => 68,
                'nextProgress' => 76,
                'image' => '/assets/images/prototype/orbita-nove-backdrop.svg',
            ],
            [
                'id' => 'jardim-neon',
                'title' => 'Jardim Neon',
                'episode' => 'Temporada 1 · Episódio 8',
                'next' => 'Depois da chuva',
                'progress' => 42,
                'nextProgress' => 50,
                'image' => '/assets/images/prototype/jardim-neon-backdrop.svg',
            ],
            [
                'id' => 'atlas-vermelho',
                'title' => 'Atlas Vermelho',
                'episode' => 'Temporada 3 · Episódio 2',
                'next' => 'O mapa invertido',
                'progress' => 81,
                'nextProgress' => 88,
                'image' => '/assets/images/prototype/atlas-vermelho-backdrop.svg',
            ],
        ];
    }

    /** @return list<array<string, null|string>> */
    private function watchlist(): array
    {
        return [
            ['id' => 'mare-de-vidro', 'title' => 'Maré de Vidro', 'type' => 'Filme', 'year' => '2026', 'image' => '/assets/images/prototype/mare-de-vidro.svg'],
            ['id' => 'sinal-de-inverno', 'title' => 'Sinal de Inverno', 'type' => 'Série', 'year' => '2025', 'image' => '/assets/images/prototype/sinal-de-inverno.svg'],
            ['id' => 'kintsugi-sete', 'title' => 'Kintsugi 7', 'type' => 'Anime', 'year' => '2026', 'image' => '/assets/images/prototype/kintsugi-sete.svg'],
            ['id' => 'depois-do-sol', 'title' => 'Depois do Sol', 'type' => 'Filme', 'year' => '2024', 'image' => '/assets/images/prototype/depois-do-sol.svg'],
        ];
    }

    /** @return list<array<string, null|string>> */
    private function releases(): array
    {
        return [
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
    }

    /** @return list<array<string, null|string>> */
    private function recent(): array
    {
        return [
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
