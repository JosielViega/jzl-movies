<?php

declare(strict_types=1);

namespace App\Prototype;

final class DiscoveryFixtures
{
    public const TYPES = ['todos' => 'Todos', 'filmes' => 'Filmes', 'series' => 'Séries', 'animes' => 'Animes'];
    public const ORDERS = ['titulo' => 'Título', 'recentes' => 'Ano de lançamento — mais recentes'];

    public function __construct(private readonly MediaDetailsFixtures $mediaFixtures = new MediaDetailsFixtures())
    {
    }

    /** @return array<string, mixed> */
    public function search(string $scenario, mixed $query, mixed $type, mixed $genre, mixed $year, mixed $order): array
    {
        [$query, $queryError] = $this->query($query);
        $type = is_string($type) && isset(self::TYPES[$type]) ? $type : 'todos';
        $order = is_string($order) && isset(self::ORDERS[$order]) ? $order : 'titulo';
        $catalogue = $this->catalogue($scenario);
        $genres = $this->genres($catalogue);
        $years = array_values(array_unique(array_column($catalogue, 'year')));
        rsort($years, SORT_STRING);
        $genre = is_string($genre) && isset($genres[$genre]) ? $genre : 'todos';
        $year = is_string($year) && in_array($year, $years, true) ? $year : 'todos';
        $restrictive = $query !== '' || $type !== 'todos' || $genre !== 'todos' || $year !== 'todos' || $order !== 'titulo';
        $results = $catalogue;

        if ($restrictive && $queryError === null) {
            $needle = self::fold($query);
            $results = array_values(array_filter($results, static function (array $item) use ($needle, $type, $genre, $year): bool {
                return ($needle === '' || str_contains(self::fold($item['title']), $needle))
                    && ($type === 'todos' || $item['typeKey'] === $type)
                    && ($genre === 'todos' || in_array($genre, $item['genreKeys'], true))
                    && ($year === 'todos' || $item['year'] === $year);
            }));
        } elseif ($queryError !== null) {
            $results = [];
        }

        usort($results, static function (array $left, array $right) use ($order): int {
            if ($order === 'recentes') {
                $yearOrder = strcmp($right['year'], $left['year']);
                if ($yearOrder !== 0) {
                    return $yearOrder;
                }
            }
            return self::fold($left['title']) <=> self::fold($right['title']) ?: $left['id'] <=> $right['id'];
        });

        $byId = array_column($catalogue, null, 'id');
        $section = static fn (array $ids): array => array_values(array_filter(array_map(static fn (string $id): ?array => $byId[$id] ?? null, $ids)));

        return [
            'query' => $query,
            'queryError' => $queryError,
            'type' => $type,
            'genre' => $genre,
            'year' => $year,
            'order' => $order,
            'types' => self::TYPES,
            'genres' => ['todos' => 'Todos os gêneros'] + $genres,
            'years' => $years,
            'orders' => self::ORDERS,
            'isDiscovery' => !$restrictive,
            'results' => $results,
            'total' => count($results),
            'sections' => [
                ['key' => 'trending', 'title' => 'Em alta', 'items' => $section(['atlas-vermelho', 'jardim-neon', 'depois-do-sol'])],
                ['key' => 'movies', 'title' => 'Filmes', 'items' => $section(['mare-de-vidro', 'ultimo-fotograma', 'arquivo-fantasma'])],
                ['key' => 'series', 'title' => 'Séries', 'items' => $section(['orbita-nove', 'sinal-de-inverno', 'cidade-suspensa', 'farol-de-nevoa'])],
                ['key' => 'anime', 'title' => 'Animes', 'items' => $section(['kintsugi-sete', 'pulsar-azul'])],
            ],
        ];
    }

    /** @return list<array<string, mixed>> */
    private function catalogue(string $scenario): array
    {
        $items = [];
        foreach ($this->mediaFixtures->ids() as $id) {
            $media = $this->mediaFixtures->forId($id, $scenario);
            $typeKey = match ($media['type']) { 'Filme' => 'filmes', 'Anime' => 'animes', default => 'series' };
            $items[] = [
                'id' => $id, 'title' => $media['title'], 'type' => $media['type'], 'typeKey' => $typeKey,
                'year' => $media['year'], 'image' => $media['image'], 'genres' => $media['genres'],
                'genreKeys' => array_map(self::slug(...), $media['genres']),
            ];
        }
        return $items;
    }

    /** @param list<array<string, mixed>> $catalogue @return array<string, string> */
    private function genres(array $catalogue): array
    {
        $genres = [];
        foreach ($catalogue as $item) {
            foreach ($item['genres'] as $genre) {
                $genres[self::slug($genre)] = $genre;
            }
        }
        uasort($genres, static fn (string $a, string $b): int => self::fold($a) <=> self::fold($b));
        return $genres;
    }

    /** @return array{string, null|string} */
    private function query(mixed $candidate): array
    {
        if (!is_string($candidate)) {
            return $candidate === null ? ['', null] : ['', 'Use um texto válido para pesquisar.'];
        }
        if (preg_match('//u', $candidate) !== 1 || preg_match('/\p{Cc}/u', $candidate) === 1) {
            return ['', 'A busca contém caracteres inválidos.'];
        }
        $query = trim((string) preg_replace('/\s+/u', ' ', $candidate));
        $length = mb_strlen($query);
        if ($query !== '' && $length < 2) {
            return [$query, 'Digite pelo menos 2 caracteres.'];
        }
        if ($length > 120) {
            return ['', 'A busca deve ter no máximo 120 caracteres.'];
        }
        return [$query, null];
    }

    private static function fold(string $value): string
    {
        $value = mb_strtolower($value);
        return strtr($value, ['á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c']);
    }

    private static function slug(string $value): string
    {
        return str_replace(' ', '-', self::fold($value));
    }
}
