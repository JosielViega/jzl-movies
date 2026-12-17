<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Prototype\HomeFixtures;
use App\Prototype\DiscoveryFixtures;
use App\Prototype\HistoryFixtures;
use App\Prototype\LibraryFixtures;
use App\Prototype\MediaDetailsFixtures;
use App\Prototype\ProfileFixtures;
use App\Prototype\ReleaseFixtures;

final class PrototypeController
{
    private const FRAGMENT_VERSION = 1;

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
    private readonly DiscoveryFixtures $discoveryFixtures;
    private readonly ReleaseFixtures $releaseFixtures;
    private readonly HistoryFixtures $historyFixtures;
    private readonly ProfileFixtures $profileFixtures;

    public function __construct(
        private readonly Request $request,
        private readonly View $view,
        ?HomeFixtures $fixtures = null,
        ?MediaDetailsFixtures $mediaFixtures = null,
        ?LibraryFixtures $libraryFixtures = null,
        ?DiscoveryFixtures $discoveryFixtures = null,
        ?ReleaseFixtures $releaseFixtures = null,
        ?HistoryFixtures $historyFixtures = null,
        ?ProfileFixtures $profileFixtures = null,
    ) {
        $this->mediaFixtures = $mediaFixtures ?? new MediaDetailsFixtures();
        $this->libraryFixtures = $libraryFixtures ?? new LibraryFixtures($this->mediaFixtures);
        $this->discoveryFixtures = $discoveryFixtures ?? new DiscoveryFixtures($this->mediaFixtures);
        $this->releaseFixtures = $releaseFixtures ?? new ReleaseFixtures($this->mediaFixtures);
        $this->historyFixtures = $historyFixtures ?? new HistoryFixtures($this->mediaFixtures);
        $this->profileFixtures = $profileFixtures ?? new ProfileFixtures($this->historyFixtures, $this->libraryFixtures);
        $this->fixtures = $fixtures ?? new HomeFixtures($this->mediaFixtures, $this->libraryFixtures, $this->releaseFixtures);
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

    public function history(): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $type = $this->resolveLibraryValue($this->request->query('tipo'), HistoryFixtures::TYPES, 'todos');
        $history = $this->historyFixtures->forScenario($scenario, $type);
        foreach ($history['items'] as &$item) {
            $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['mediaId'], $scenario);
        }
        unset($item);
        foreach ($history['groups'] as &$group) {
            foreach ($group['items'] as &$item) {
                $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['mediaId'], $scenario);
            }
            unset($item);
        }
        unset($group);
        $history['typeLinks'] = [];
        foreach (HistoryFixtures::TYPES as $value => $label) {
            $history['typeLinks'][$value] = $this->historyUrl($scenario, $value);
        }
        $history['clearTypeUrl'] = $history['typeLinks']['todos'];

        $pageLinks = [];
        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        return $this->respond('pages/prototype/history', [
            'title' => 'Histórico demonstrativo — JZL Movies',
            'pageHeading' => 'Histórico',
            'activePage' => 'profile',
            'currentPath' => '/prototipo/perfil/historico',
            'pageLinks' => $pageLinks,
            'navigationItems' => $this->navigationItems('profile', $scenario, false),
            'scenario' => $scenario,
            'scenarioLabels' => $this->scenarioLabels(),
            'referenceDate' => HistoryFixtures::REFERENCE_DATE,
            'referenceDateLabel' => HomeFixtures::REFERENCE_DATE_LABEL,
            'history' => $history,
            'profileUrl' => $pageLinks['profile'],
            'footerQuery' => ['tipo' => $type],
        ]);
    }

    public function media(string $id): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $media = $this->mediaFixtures->forId($id, $scenario);

        if ($media === null) {
            if ($this->isFragmentRequest()) {
                return $this->fragmentError('not_found', 404);
            }

            return Response::html($this->view->render('pages/404', [
                'title' => 'Título não encontrado',
                'path' => $this->request->path(),
            ]), 404);
        }

        $pageLinks = [];
        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        return $this->respond('pages/prototype/media-detail', [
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
        ]);
    }

    private function renderPage(string $pageKey): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));
        $page = self::PAGES[$pageKey];
        $pageLinks = [];

        foreach (self::PAGES as $key => $destination) {
            $pageLinks[$key] = $this->scenarioUrl($destination['path'], $scenario);
        }

        $pageData = [];
        $footerQuery = [];

        if ($pageKey === 'home') {
            $pageData = $this->withDetailLinks($this->fixtures->forScenario($scenario), $scenario);
        } elseif ($pageKey === 'library') {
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
        } elseif ($pageKey === 'explore') {
            $discovery = $this->discoveryFixtures->search(
                $scenario,
                $this->request->query('q'),
                $this->request->query('tipo'),
                $this->request->query('genero'),
                $this->request->query('ano'),
                $this->request->query('ordem'),
            );
            foreach ($discovery['results'] as &$item) {
                $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['id'], $scenario);
            }
            unset($item);
            foreach ($discovery['sections'] as &$section) {
                foreach ($section['items'] as &$item) {
                    $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['id'], $scenario);
                }
                unset($item);
            }
            unset($section);
            $discovery['clearUrl'] = $this->scenarioUrl('/prototipo/explorar', $scenario);
            $pageData['discovery'] = $discovery;
            $footerQuery = ['q' => $discovery['query'], 'tipo' => $discovery['type'], 'genero' => $discovery['genre'], 'ano' => $discovery['year'], 'ordem' => $discovery['order']];
        } elseif ($pageKey === 'releases') {
            $type = $this->resolveLibraryValue($this->request->query('tipo'), ReleaseFixtures::TYPES, 'todos');
            $releasesPage = $this->releaseFixtures->forScenario($scenario, $type);
            foreach ($releasesPage['groups'] as &$group) {
                foreach ($group['items'] as &$item) {
                    $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['mediaId'], $scenario);
                }
                unset($item);
            }
            unset($group);
            $releasesPage['typeLinks'] = [];
            foreach (ReleaseFixtures::TYPES as $value => $label) {
                $releasesPage['typeLinks'][$value] = '/prototipo/lancamentos?' . http_build_query(['cenario' => $scenario, 'tipo' => $value], '', '&', PHP_QUERY_RFC3986);
            }
            $releasesPage['clearTypeUrl'] = $releasesPage['typeLinks']['todos'];
            $pageData['releasesPage'] = $releasesPage;
            $footerQuery = ['tipo' => $type];
        } elseif ($pageKey === 'profile') {
            $profile = $this->profileFixtures->forScenario($scenario);
            foreach ($profile['recent'] as &$item) {
                $item['href'] = $this->scenarioUrl('/prototipo/titulo/' . $item['id'], $scenario);
            }
            unset($item);
            $pageData['profile'] = $profile;
            $pageData['historyUrl'] = $this->historyUrl($scenario, 'todos');
        }

        return $this->respond($page['view'], [
            'title' => $page['title'],
            'pageHeading' => $page['heading'],
            'activePage' => $pageKey,
            'currentPath' => $page['path'],
            'pageLinks' => $pageLinks,
            'navigationItems' => $this->navigationItems($pageKey, $scenario),
            'scenario' => $scenario,
            'scenarioLabels' => $this->scenarioLabels(),
            'referenceDate' => HomeFixtures::REFERENCE_DATE,
            'referenceDateLabel' => HomeFixtures::REFERENCE_DATE_LABEL,
            'libraryWatchingUrl' => $this->libraryUrl($scenario, 'assistindo', 'todos', 'atividade'),
            'releaseMoreUrl' => $this->scenarioUrl('/prototipo/lancamentos', $scenario),
            'footerQuery' => $footerQuery,
            ...$pageData,
        ]);
    }

    /** @return list<array{key:string,label:string,icon:string,href:string,active:bool,current:bool}> */
    private function navigationItems(?string $activePage, string $scenario, bool $markCurrent = true): array
    {
        $items = [];

        foreach (self::PAGES as $key => $page) {
            $items[] = [
                'key' => $key,
                'label' => $page['label'],
                'icon' => $page['icon'],
                'href' => $this->scenarioUrl($page['path'], $scenario),
                'active' => $key === $activePage,
                'current' => $markCurrent && $key === $activePage,
            ];
        }

        return $items;
    }

    /** @param array<string, mixed> $data */
    private function respond(string $view, array $data): Response
    {
        if (!$this->isFragmentRequest()) {
            return Response::html($this->view->render($view, $data, 'layouts/prototype'));
        }

        $html = $this->view->render($view, $data, 'layouts/prototype-fragment');

        return $this->fragmentResponse([
            'version' => self::FRAGMENT_VERSION,
            'title' => (string) $data['title'],
            'heading' => (string) $data['pageHeading'],
            'contentOwnsHeading' => (bool) ($data['contentOwnsHeading'] ?? false),
            'scenario' => (string) $data['scenario'],
            'navigation' => $data['navigationItems'],
            'html' => $html,
        ]);
    }

    private function isFragmentRequest(): bool
    {
        return $this->request->query('__jzl_fragment') === '1';
    }

    private function fragmentError(string $code, int $status): Response
    {
        return $this->fragmentResponse([
            'version' => self::FRAGMENT_VERSION,
            'error' => $code,
        ], $status);
    }

    /** @param array<string, mixed> $payload */
    private function fragmentResponse(array $payload, int $status = 200): Response
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return new Response($body, $status, [
            'Content-Type' => 'application/json; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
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

    private function historyUrl(string $scenario, string $type): string
    {
        return '/prototipo/perfil/historico?' . http_build_query([
            'cenario' => $scenario,
            'tipo' => $type,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    /** @return array<string, string> */
    private function scenarioLabels(): array
    {
        return [
            'ativo' => 'Usuário ativo',
            'novo' => 'Usuário novo',
            'em-dia' => 'Usuário em dia',
        ];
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
