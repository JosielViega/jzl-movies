<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Prototype\HomeFixtures;
use App\Prototype\LibraryFixtures;
use App\Prototype\MediaDetailsFixtures;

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
    private readonly LibraryFixtures $libraryFixtures;
    private readonly MediaDetailsFixtures $mediaFixtures;

    public function __construct(
        private readonly Request $request,
        private readonly View $view,
        ?HomeFixtures $fixtures = null,
        ?MediaDetailsFixtures $mediaFixtures = null,
        ?LibraryFixtures $libraryFixtures = null,
    ) {
        $this->mediaFixtures = $mediaFixtures ?? new MediaDetailsFixtures();
        $this->libraryFixtures = $libraryFixtures ?? new LibraryFixtures($this->mediaFixtures);
        $this->fixtures = $fixtures ?? new HomeFixtures($this->mediaFixtures, $this->libraryFixtures);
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

    public function media(string $id): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $media = $this->mediaFixtures->forId($id, $scenario);

        if ($media === null) {
            return Response::html($this->view->render('pages/404', [
                'title' => 'Título não encontrado',
                'path' => $this->request->path(),
            ]), 404);
        }

        $pageLinks = [];
        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        return Response::html($this->view->render('pages/prototype/media-detail', [
            'title' => $media['title'] . ' — JZL Movies',
            'pageHeading' => 'Detalhes',
            'contentOwnsHeading' => true,
            'activePage' => null,
            'currentPath' => '/prototipo/titulo/' . $id,
            'pageLinks' => $pageLinks,
            'navigationItems' => $this->navigationItems(null, $scenario),
            'scenario' => $scenario,
            'scenarioLabels' => [
                'ativo' => 'Usuário ativo',
                'novo' => 'Usuário novo',
                'em-dia' => 'Usuário em dia',
            ],
            'referenceDate' => MediaDetailsFixtures::REFERENCE_DATE,
            'referenceDateLabel' => HomeFixtures::REFERENCE_DATE_LABEL,
            'media' => $media,
            'libraryState' => $this->libraryFixtures->project($media),
            'footerQuery' => [],
        ], 'layouts/prototype'));
    }

    private function renderPage(string $pageKey): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $page = self::PAGES[$pageKey];
        $pageLinks = [];

        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        $pageData = $this->withDetailLinks($this->fixtures->forScenario($scenario), $scenario);
        $footerQuery = [];

        if ($pageKey === 'library') {
            $category = $this->resolveLibraryValue($this->request->query('categoria'), LibraryFixtures::CATEGORIES, 'quero-assistir');
            $type = $this->resolveLibraryValue($this->request->query('tipo'), LibraryFixtures::TYPES, 'todos');
            $order = $this->resolveLibraryValue($this->request->query('ordem'), LibraryFixtures::ORDERS, 'atividade');
            $library = $this->libraryFixtures->forScenario($scenario, $category, $type, $order);
            foreach ($library['items'] as &$item) {
                $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['id'], $scenario);
            }
            unset($item);

            $library['categoryLinks'] = [];
            foreach (LibraryFixtures::CATEGORIES as $value => $label) {
                $library['categoryLinks'][$value] = $this->libraryUrl($scenario, $value, $type, $order);
            }
            $library['typeLinks'] = [];
            foreach (LibraryFixtures::TYPES as $value => $label) {
                $library['typeLinks'][$value] = $this->libraryUrl($scenario, $category, $value, $order);
            }
            $library['clearTypeUrl'] = $this->libraryUrl($scenario, $category, 'todos', $order);
            $pageData['library'] = $library;
            $footerQuery = ['categoria' => $category, 'tipo' => $type, 'ordem' => $order];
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
            'libraryWatchingUrl' => $this->libraryUrl($scenario, 'assistindo', 'todos', 'atividade'),
            'footerQuery' => $footerQuery,
            ...$pageData,
        ], 'layouts/prototype'));
    }

    /** @return list<array{label:string,icon:string,href:string,active:bool}> */
    private function navigationItems(?string $activePage, string $scenario): array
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

    private function libraryUrl(string $scenario, string $category, string $type, string $order): string
    {
        return '/prototipo/minha-lista?' . http_build_query([
            'cenario' => $scenario,
            'categoria' => $category,
            'tipo' => $type,
            'ordem' => $order,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function withDetailLinks(array $data, string $scenario): array
    {
        foreach (['watching', 'watchlist', 'releases', 'recent', 'trending', 'explore'] as $collection) {
            foreach ($data[$collection] as &$item) {
                $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['id'], $scenario);
            }
            unset($item);
        }

        return $data;
    }

    private function resolveScenario(mixed $candidate): string
    {
        if (!is_string($candidate) || !in_array($candidate, self::SCENARIOS, true)) {
            return 'ativo';
        }

        return $candidate;
    }

    /** @param array<string, string> $allowed */
    private function resolveLibraryValue(mixed $candidate, array $allowed, string $default): string
    {
        if (!is_string($candidate) || !array_key_exists($candidate, $allowed)) {
            return $default;
        }

        return $candidate;
    }
}
