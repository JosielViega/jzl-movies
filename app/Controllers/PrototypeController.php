<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Core\View;

final class PrototypeController
{
    public function __construct(private readonly View $view)
    {
    }

    public function index(): Response
    {
        return Response::html($this->view->render('pages/prototype', [
            'title' => 'Início experimental — JZL Movies',
            'watching' => [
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
            ],
            'watchlist' => [
                ['title' => 'Maré de Vidro', 'type' => 'Filme', 'year' => '2026', 'image' => '/assets/images/prototype/mare-de-vidro.svg'],
                ['title' => 'Sinal de Inverno', 'type' => 'Série', 'year' => '2025', 'image' => '/assets/images/prototype/sinal-de-inverno.svg'],
                ['title' => 'Kintsugi 7', 'type' => 'Anime', 'year' => '2026', 'image' => '/assets/images/prototype/kintsugi-sete.svg'],
                ['title' => 'Depois do Sol', 'type' => 'Filme', 'year' => '2024', 'image' => '/assets/images/prototype/depois-do-sol.svg'],
            ],
            'explore' => [
                ['title' => 'Cidade Suspensa', 'type' => 'Série', 'year' => '2026', 'image' => '/assets/images/prototype/cidade-suspensa.svg'],
                ['title' => 'Pulsar Azul', 'type' => 'Anime', 'year' => '2025', 'image' => '/assets/images/prototype/pulsar-azul.svg'],
                ['title' => 'Arquivo Fantasma', 'type' => 'Filme', 'year' => '2026', 'image' => '/assets/images/prototype/imagem-ausente.svg'],
            ],
        ], 'layouts/prototype'));
    }
}
