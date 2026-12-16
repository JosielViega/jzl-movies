<?php

declare(strict_types=1);

namespace App\Prototype;

final class MediaDetailsFixtures
{
    public const REFERENCE_DATE = '2026-12-18';

    /** @return list<string> */
    public function ids(): array
    {
        return array_keys($this->catalogue());
    }

    /** @return null|array<string, mixed> */
    public function forId(string $id, string $scenario): ?array
    {
        $media = $this->catalogue()[$id] ?? null;

        if ($media === null) {
            return null;
        }

        if ($scenario === 'novo') {
            $media['inCollection'] = false;
            $media['watched'] = false;
        }

        foreach ($media['seasons'] as &$season) {
            foreach ($season['episodes'] as &$episode) {
                if ($scenario === 'novo') {
                    $episode['watched'] = false;
                } elseif ($scenario === 'em-dia' && $media['inCollection'] && $episode['availability'] === 'available') {
                    $episode['watched'] = true;
                }
            }
            unset($episode);
        }
        unset($season);

        $media['progress'] = $this->episodeProgress($media['seasons']);

        return $media;
    }

    /** @param list<array<string, mixed>> $seasons @return array<string, int|string|null> */
    private function episodeProgress(array $seasons): array
    {
        $eligible = 0;
        $watched = 0;
        $next = null;
        $lastAvailableSeason = null;
        $lastKnownSeason = null;

        foreach ($seasons as $season) {
            $lastKnownSeason = $season['number'];
            foreach ($season['episodes'] as $episode) {
                if ($episode['availability'] !== 'available') {
                    continue;
                }

                $eligible++;
                $lastAvailableSeason = $season['number'];
                if ($episode['watched']) {
                    $watched++;
                } elseif ($next === null) {
                    $next = [
                        'id' => $episode['id'],
                        'title' => $episode['title'],
                        'season' => $season['number'],
                        'episode' => $episode['number'],
                    ];
                }
            }
        }

        $percent = $eligible > 0 ? (int) round($watched / $eligible * 100) : 0;
        $afterWatched = $next === null ? $watched : $watched + 1;
        $afterPercent = $eligible > 0 ? (int) round($afterWatched / $eligible * 100) : 0;

        return [
            'eligible' => $eligible,
            'watched' => $watched,
            'percent' => $percent,
            'afterPercent' => $afterPercent,
            'nextId' => $next['id'] ?? null,
            'nextTitle' => $next['title'] ?? null,
            'nextSeason' => $next['season'] ?? null,
            'nextEpisode' => $next['episode'] ?? null,
            'initialSeason' => $next['season'] ?? $lastAvailableSeason ?? $lastKnownSeason,
        ];
    }

    /** @return array<string, array<string, mixed>> */
    private function catalogue(): array
    {
        $catalogue = [
            'orbita-nove' => $this->episodic(
                'orbita-nove', 'Órbita Nove', 'Série', '2026',
                ['Ficção científica', 'Drama'], '/assets/images/prototype/orbita-nove-backdrop.svg',
                'Uma tripulação civil rastreia uma cidade que só aparece quando a estação orbital entra na sombra.',
                [
                    $this->season(1, [
                        $this->episode('orbita-nove-t1e1', 1, 'Primeiro eclipse', '2026-10-02', '48 min', true, 'available', 48, '2026-10-02'),
                        $this->episode('orbita-nove-t1e2', 2, 'Sinais no casco', '2026-10-09', '46 min', true, 'available', 46, '2026-10-09'),
                        $this->episode('orbita-nove-t1e3', 3, 'Linha de retorno', '2026-10-16', '51 min', true, 'available', 51, '2026-10-16'),
                    ]),
                    $this->season(2, [
                        $this->episode('orbita-nove-t2e1', 1, 'Nova aproximação', '2026-11-26', '47 min', true, 'available', 47, '2026-11-26'),
                        $this->episode('orbita-nove-t2e2', 2, 'A segunda luz', '2026-12-03', '49 min', true, 'available', 49, '2026-12-03'),
                        $this->episode('orbita-nove-t2e3', 3, 'Cartografia do silêncio', '2026-12-10', '50 min', true, 'available', 50, '2026-12-10'),
                        $this->episode('orbita-nove-t2e4', 4, 'Margem de erro', '2026-12-17', '45 min', true, 'available', 45, '2026-12-17'),
                        $this->episode('orbita-nove-t2e5', 5, 'A cidade que dorme', '2026-12-18', '52 min', false, 'available', 52, '2026-12-18'),
                        $this->episode('orbita-nove-t2e6', 6, 'Ponto cego', '2026-12-24', 'Duração a confirmar', false, 'future', null),
                    ]),
                ],
            ),
            'jardim-neon' => $this->episodic(
                'jardim-neon', 'Jardim Neon', 'Série', '2026',
                ['Drama', 'Mistério'], '/assets/images/prototype/jardim-neon-backdrop.svg',
                'Num bairro iluminado por estufas noturnas, três vizinhos tentam reconstruir a origem de uma chuva luminosa.',
                [$this->season(1, [
                    $this->episode('jardim-neon-t1e7', 7, 'Raízes elétricas', '2026-12-11', '43 min', true, 'available', 43, '2026-12-11'),
                    $this->episode('jardim-neon-t1e8', 8, 'Depois da chuva', '2026-12-18', '44 min', false, 'available', 44, '2026-12-18'),
                ])],
            ),
            'atlas-vermelho' => $this->episodic(
                'atlas-vermelho', 'Atlas Vermelho', 'Série', '2026',
                ['Aventura', 'Suspense'], '/assets/images/prototype/atlas-vermelho-backdrop.svg',
                'Mapas impossíveis conduzem uma pesquisadora por fronteiras que mudam de lugar a cada amanhecer.',
                [$this->season(3, [
                    $this->episode('atlas-vermelho-t3e1', 1, 'A dobra', '2026-12-11', '50 min', true, 'available', 50, '2026-12-11'),
                    $this->episode('atlas-vermelho-t3e2', 2, 'O mapa invertido', '2026-12-18', '53 min', false, 'available', 53, '2026-12-18'),
                ])],
            ),
            'mare-de-vidro' => $this->movie(
                'mare-de-vidro', 'Maré de Vidro', '2026', ['Drama', 'Fantasia'],
                '/assets/images/prototype/mare-de-vidro.svg',
                'Uma restauradora atravessa uma costa cristalizada em busca das memórias que o mar devolveu.',
                'future', 'Estreia em 20 de dezembro de 2026', 'Duração a confirmar', true, false, '2026-12-20',
            ),
            'sinal-de-inverno' => $this->episodic(
                'sinal-de-inverno', 'Sinal de Inverno', 'Série', '2025',
                ['Mistério', 'Drama'], '/assets/images/prototype/sinal-de-inverno.svg',
                'Uma rádio isolada recebe transmissões de uma cidade que desapareceu durante o inverno anterior.',
                [
                    $this->season(1, [
                        $this->episode('sinal-de-inverno-t1e1', 1, 'Frequência baixa', '2025-08-14', '45 min', true, 'available', 45, '2026-12-13'),
                        $this->episode('sinal-de-inverno-t1e2', 2, 'Ruído branco', '2026-12-14', '47 min', false, 'available', 47, '2026-12-14'),
                    ]),
                    $this->season(2, [
                        $this->episode('sinal-de-inverno-t2e1', 1, 'Título não divulgado', null, 'Duração a confirmar', false, 'unknown', null),
                    ], 'Temporada 2 · estreia em 22 de dezembro de 2026', '2026-12-22'),
                ],
            ),
            'kintsugi-sete' => $this->episodic(
                'kintsugi-sete', 'Kintsugi 7', 'Anime', '2026',
                ['Aventura', 'Fantasia'], '/assets/images/prototype/kintsugi-sete.svg',
                'Sete aprendizes unem fragmentos de um artefato antigo enquanto descobrem as marcas que preferiam esconder.',
                [$this->season(1, [
                    $this->episode('kintsugi-sete-t1e1', 1, 'Fragmento dourado', '2026-12-09', '24 min', true, 'available', 24, '2026-12-09'),
                    $this->episode('kintsugi-sete-t1e2', 2, 'A linha visível', '2026-12-16', '24 min', false, 'available', 24, '2026-12-16'),
                    $this->episode('kintsugi-sete-t1e3', 3, 'Próxima emenda', '2026-12-23', '24 min', false, 'future', 24),
                ])],
            ),
            'depois-do-sol' => $this->movie(
                'depois-do-sol', 'Depois do Sol', '2024', ['Drama'],
                '/assets/images/prototype/depois-do-sol.svg',
                'Dois irmãos voltam à cidade natal para encerrar um cinema e encontram uma última sessão preparada para eles.',
                'released', 'Disponível desde 18 de julho de 2024', '1h 47min', true, false, '2024-07-18', 107,
            ),
            'ultimo-fotograma' => $this->movie(
                'ultimo-fotograma', 'Último Fotograma', '2023', ['Drama', 'Mistério'], null,
                'Uma montadora encontra, no último rolo de um cinema fechado, a cena que faltava à história de sua família.',
                'released', 'Disponível desde 12 de maio de 2023', '1h 39min', true, true, '2023-05-12', 99, '2026-12-12',
            ),
            'farol-de-nevoa' => $this->episodic(
                'farol-de-nevoa', 'Farol de Névoa', 'Série', '2027',
                ['Drama', 'Mistério'], null,
                'Uma equipe chega a um farol sem registros de transmissão e encontra um diário ainda incompleto.',
                [], true, 'unknown', 'Disponibilidade não confirmada',
            ),
            'cidade-suspensa' => $this->episodic(
                'cidade-suspensa', 'Cidade Suspensa', 'Série', '2026',
                ['Ficção científica', 'Aventura'], '/assets/images/prototype/cidade-suspensa.svg',
                'Mensageiros cruzam pontes móveis para manter conectados os últimos bairros de uma cidade aérea.',
                [$this->season(1, [
                    $this->episode('cidade-suspensa-t1e1', 1, 'Ponte leste', '2026-09-04', '41 min', false, 'available', 41),
                ])], false,
            ),
            'pulsar-azul' => $this->episodic(
                'pulsar-azul', 'Pulsar Azul', 'Anime', '2025',
                ['Ficção científica', 'Aventura'], '/assets/images/prototype/pulsar-azul.svg',
                'Uma piloto novata segue um pulso azul que parece responder às suas lembranças.',
                [$this->season(1, [
                    $this->episode('pulsar-azul-t1e1', 1, 'Partida', '2025-06-07', '23 min', false, 'available', 23),
                ])], false,
            ),
            'arquivo-fantasma' => $this->movie(
                'arquivo-fantasma', 'Arquivo Fantasma', '2026', ['Mistério'], null,
                'Um arquivista encontra documentos de acontecimentos que ainda não ocorreram.',
                'unknown', 'Lançamento não confirmado', 'Duração não informada', false, false,
            ),
        ];

        $metadata = [
            'orbita-nove' => ['storyState' => 'ongoing', 'addedAt' => '2026-10-01', 'activityAt' => '2026-12-18'],
            'jardim-neon' => ['storyState' => 'ongoing', 'addedAt' => '2026-10-18', 'activityAt' => '2026-12-18'],
            'atlas-vermelho' => ['storyState' => 'ended', 'addedAt' => '2026-11-02', 'activityAt' => '2026-12-18'],
            'mare-de-vidro' => ['storyState' => null, 'addedAt' => '2026-11-20', 'activityAt' => '2026-12-01'],
            'sinal-de-inverno' => ['storyState' => 'ongoing', 'addedAt' => '2025-08-10', 'activityAt' => '2026-12-14'],
            'kintsugi-sete' => ['storyState' => 'ongoing', 'addedAt' => '2026-12-01', 'activityAt' => '2026-12-16'],
            'depois-do-sol' => ['storyState' => null, 'addedAt' => '2026-09-08', 'activityAt' => '2026-11-30'],
            'ultimo-fotograma' => ['storyState' => null, 'addedAt' => '2026-08-12', 'activityAt' => '2026-12-12'],
            'farol-de-nevoa' => ['storyState' => 'unknown', 'addedAt' => '2026-12-05', 'activityAt' => '2026-12-05'],
            'cidade-suspensa' => ['storyState' => 'ongoing', 'addedAt' => '2026-09-01', 'activityAt' => '2026-09-04'],
            'pulsar-azul' => ['storyState' => 'ongoing', 'addedAt' => '2025-06-01', 'activityAt' => '2025-06-07'],
            'arquivo-fantasma' => ['storyState' => null, 'addedAt' => '2026-12-02', 'activityAt' => '2026-12-02'],
        ];

        foreach ($catalogue as $id => &$media) {
            $media = [...$media, ...$metadata[$id]];
        }
        unset($media);

        return $catalogue;
    }

    /** @param list<string> $genres @return array<string, mixed> */
    private function movie(
        string $id,
        string $title,
        string $year,
        array $genres,
        ?string $image,
        string $synopsis,
        string $releaseState,
        string $releaseLabel,
        string $duration,
        bool $inCollection,
        bool $watched,
        ?string $releaseDateIso = null,
        ?int $durationMinutes = null,
        ?string $watchedAtIso = null,
    ): array {
        return [
            'id' => $id,
            'title' => $title,
            'type' => 'Filme',
            'year' => $year,
            'duration' => $duration,
            'durationMinutes' => $durationMinutes,
            'genres' => $genres,
            'releaseState' => $releaseState,
            'releaseLabel' => $releaseLabel,
            'releaseDateIso' => $releaseDateIso,
            'image' => $image,
            'backdrop' => $image,
            'synopsis' => $synopsis,
            'inCollection' => $inCollection,
            'watched' => $watched,
            'watchedAtIso' => $watchedAtIso,
            'seasons' => [],
        ];
    }

    /** @param list<string> $genres @param list<array<string, mixed>> $seasons @return array<string, mixed> */
    private function episodic(
        string $id,
        string $title,
        string $type,
        string $year,
        array $genres,
        ?string $image,
        string $synopsis,
        array $seasons,
        bool $inCollection = true,
        string $releaseState = 'released',
        string $releaseLabel = 'Em exibição',
    ): array {
        return [
            'id' => $id,
            'title' => $title,
            'type' => $type,
            'year' => $year,
            'duration' => null,
            'durationMinutes' => null,
            'genres' => $genres,
            'releaseState' => $releaseState,
            'releaseLabel' => $releaseLabel,
            'image' => $image,
            'backdrop' => $image,
            'synopsis' => $synopsis,
            'inCollection' => $inCollection,
            'watched' => false,
            'seasons' => $seasons,
        ];
    }

    /** @param list<array<string, mixed>> $episodes @return array<string, mixed> */
    private function season(int $number, array $episodes, ?string $note = null, ?string $releaseDateIso = null): array
    {
        return [
            'number' => $number,
            'label' => 'Temporada ' . $number,
            'note' => $note,
            'releaseDateIso' => $releaseDateIso,
            'episodes' => $episodes,
        ];
    }

    /** @return array<string, mixed> */
    private function episode(
        string $id,
        int $number,
        string $title,
        ?string $date,
        string $duration,
        bool $watched,
        string $availability = 'available',
        ?int $durationMinutes = null,
        ?string $watchedAtIso = null,
    ): array {
        return [
            'id' => $id,
            'number' => $number,
            'title' => $title,
            'dateIso' => $date,
            'dateLabel' => $date === null ? 'Exibição não confirmada' : (new \DateTimeImmutable($date))->format('d/m/Y'),
            'duration' => $duration,
            'durationMinutes' => $durationMinutes,
            'availability' => $availability,
            'watched' => $watched,
            'watchedAtIso' => $watchedAtIso,
        ];
    }
}
