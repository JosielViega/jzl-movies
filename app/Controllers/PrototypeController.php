<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Prototype\HomeFixtures;

final class PrototypeController
{
    private const SCENARIOS = ['ativo', 'novo', 'em-dia'];

    private const PAGES = [
        'home' => [
            'path' => '/prototipo',
            'label' => 'Início',
            'icon' => 'home',
            'view' => 'pages/prototype',
            'title' => 'Início experimental — JZL Movies',
            'heading' => 'Início',
        ],
        'explore' => [
            'path' => '/prototipo/explorar',
            'label' => 'Explorar',
            'icon' => 'compass',
            'view' => 'pages/prototype/explore',
            'title' => 'Explorar — JZL Movies',
            'heading' => 'Explorar',
        ],
        'library' => [
            'path' => '/prototipo/minha-lista',
            'label' => 'Minha Lista',
            'icon' => 'bookmark',
            'view' => 'pages/prototype/library',
            'title' => 'Minha Lista — JZL Movies',
            'heading' => 'Minha Lista',
        ],
        'releases' => [
            'path' => '/prototipo/lancamentos',
            'label' => 'Lançamentos',
            'icon' => 'calendar',
            'view' => 'pages/prototype/releases',
            'title' => 'Lançamentos — JZL Movies',
            'heading' => 'Lançamentos',
        ],
        'profile' => [
            'path' => '/prototipo/perfil',
            'label' => 'Perfil',
            'icon' => 'user',
            'view' => 'pages/prototype/profile',
            'title' => 'Perfil demonstrativo — JZL Movies',
            'heading' => 'Perfil',
        ],
    ];

    private readonly HomeFixtures $fixtures;

    public function __construct(
        private readonly Request $request,
        private readonly View $view,
        ?HomeFixtures $fixtures = null,
    ) {
        $this->fixtures = $fixtures ?? new HomeFixtures();
    }

    public function index(): Response
    {
        return $this->renderPage('home');
    }

    public function explore(): Response
    {
        return $this->renderPage('explore');
    }

    public function library(): Response
    {
        return $this->renderPage('library');
    }

    public function releases(): Response
    {
        return $this->renderPage('releases');
    }

    public function profile(): Response
    {
        return $this->renderPage('profile');
    }

    private function renderPage(string $pageKey): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $page = self::PAGES[$pageKey];
        $pageLinks = [];

        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        return Response::html($this->view->render($page['view'], [
            'title' => $page['title'],
            'pageHeading' => $page['heading'],
            'activePage' => $pageKey,
            'currentPath' => $page['path'],
            'pageLinks' => $pageLinks,
            'navigationItems' => $this->navigationItems($pageKey, $scenario),
            'scenario' => $scenario,
            'scenarioLabels' => [
                'ativo' => 'Usuário ativo',
                'novo' => 'Usuário novo',
                'em-dia' => 'Usuário em dia',
            ],
            'referenceDate' => HomeFixtures::REFERENCE_DATE,
            'referenceDateLabel' => HomeFixtures::REFERENCE_DATE_LABEL,
            ...$this->fixtures->forScenario($scenario),
        ], 'layouts/prototype'));
    }

    /** @return list<array{label:string,icon:string,href:string,active:bool}> */
    private function navigationItems(string $activePage, string $scenario): array
    {
        $items = [];

        foreach (self::PAGES as $key => $page) {
            $items[] = [
                'label' => $page['label'],
                'icon' => $page['icon'],
                'href' => $this->scenarioUrl($page['path'], $scenario),
                'active' => $key === $activePage,
            ];
        }

        return $items;
    }

    private function scenarioUrl(string $path, string $scenario): string
    {
        return $path . '?cenario=' . rawurlencode($scenario);
    }

    private function resolveScenario(mixed $candidate): string
    {
        if (!is_string($candidate) || !in_array($candidate, self::SCENARIOS, true)) {
            return 'ativo';
        }

        return $candidate;
    }
}
