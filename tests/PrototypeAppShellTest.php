<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PrototypeAppShellTest extends TestCase
{
    /** @return iterable<string, array{string,string,string,bool}> */
    public static function prototypeRoutes(): iterable
    {
        yield 'home' => ['/prototipo', 'Início experimental — JZL Movies', 'Início', false];
        yield 'explore' => ['/prototipo/explorar', 'Explorar — JZL Movies', 'Explorar', false];
        yield 'library' => ['/prototipo/minha-lista', 'Minha Lista — JZL Movies', 'Minha Lista', false];
        yield 'releases' => ['/prototipo/lancamentos', 'Lançamentos — JZL Movies', 'Lançamentos', false];
        yield 'profile' => ['/prototipo/perfil', 'Perfil demonstrativo — JZL Movies', 'Perfil', false];
        yield 'history' => ['/prototipo/perfil/historico', 'Histórico demonstrativo — JZL Movies', 'Histórico', false];
        yield 'details' => ['/prototipo/titulo/orbita-nove', 'Órbita Nove — JZL Movies', 'Detalhes', true];
    }

    #[DataProvider('prototypeRoutes')]
    public function testEveryRouteKeepsACompleteProgressivelyEnhancedDocument(
        string $path,
        string $title,
        string $heading,
        bool $contentOwnsHeading,
    ): void {
        $response = $this->dispatch($path, ['cenario' => 'ativo']);
        $body = $response->body();

        self::assertSame(200, $response->status());
        self::assertSame('text/html; charset=UTF-8', $response->headers()['Content-Type']);
        self::assertStringStartsWith('<!doctype html>', $body);
        self::assertStringContainsString('<title>' . $title . '</title>', $body);
        self::assertStringContainsString('data-prototype-page-region', $body);
        self::assertStringContainsString('/assets/js/prototype-navigation.js?v=jzl09a', $body);
        self::assertSame(1, substr_count($body, 'data-prototype-feedback'));
        self::assertSame(1, substr_count($body, '<h1'));
        self::assertStringContainsString($contentOwnsHeading ? '<p>' . $heading . '</p>' : '<h1>' . $heading . '</h1>', $body);
    }

    #[DataProvider('prototypeRoutes')]
    public function testEveryRouteReturnsTheVersionedFragmentContract(
        string $path,
        string $title,
        string $heading,
        bool $contentOwnsHeading,
    ): void {
        $response = $this->dispatch($path, ['cenario' => 'ativo', '__jzl_fragment' => '1']);
        $payload = $this->decode($response);

        self::assertSame(200, $response->status());
        self::assertSame('application/json; charset=UTF-8', $response->headers()['Content-Type']);
        self::assertSame('private, no-store', $response->headers()['Cache-Control']);
        self::assertSame(['version', 'title', 'heading', 'contentOwnsHeading', 'scenario', 'navigation', 'html'], array_keys($payload));
        self::assertSame(1, $payload['version']);
        self::assertSame($title, $payload['title']);
        self::assertSame($heading, $payload['heading']);
        self::assertSame($contentOwnsHeading, $payload['contentOwnsHeading']);
        self::assertSame('ativo', $payload['scenario']);
        self::assertCount(5, $payload['navigation']);
        self::assertStringContainsString('prototype-demo-footer', $payload['html']);
        self::assertStringNotContainsString('<!doctype', strtolower($payload['html']));
        self::assertStringNotContainsString('<html', strtolower($payload['html']));
        self::assertStringNotContainsString('<script', strtolower($payload['html']));
        self::assertStringNotContainsString('prototype-icon-sprite', $payload['html']);
        self::assertStringNotContainsString('prototype-sidebar', $payload['html']);
        self::assertStringNotContainsString('prototype-bottom-nav', $payload['html']);
        self::assertStringNotContainsString('data-prototype-feedback', $payload['html']);
        self::assertStringNotContainsString('https://', $payload['html']);
        self::assertStringNotContainsString('http://', $payload['html']);
    }

    public function testOnlyTheExactScalarFragmentFlagActivatesJson(): void
    {
        foreach ([null, '0', 'true', ['1']] as $fragment) {
            $query = ['cenario' => 'ativo'];
            if ($fragment !== null) {
                $query['__jzl_fragment'] = $fragment;
            }
            $response = $this->dispatch('/prototipo/explorar', $query);

            self::assertSame('text/html; charset=UTF-8', $response->headers()['Content-Type']);
            self::assertStringStartsWith('<!doctype html>', $response->body());
        }
    }

    public function testFragmentsPreserveValidatedScenarioSearchAndFiltersWithoutReflection(): void
    {
        $payload = $this->decode($this->dispatch('/prototipo/explorar', [
            'cenario' => 'novo',
            'q' => 'sinal',
            'tipo' => 'series',
            'genero' => 'misterio',
            'ano' => '2025',
            'ordem' => 'recentes',
            '__jzl_fragment' => '1',
        ]));

        self::assertSame('novo', $payload['scenario']);
        self::assertStringContainsString('value="sinal"', $payload['html']);
        self::assertStringContainsString('<option value="series" selected>', $payload['html']);
        self::assertStringContainsString('<option value="misterio" selected>', $payload['html']);
        self::assertStringContainsString('<option value="2025" selected>', $payload['html']);
        self::assertStringContainsString('<option value="recentes" selected>', $payload['html']);
        self::assertStringNotContainsString('__jzl_fragment', $payload['html']);

        $escaped = $this->decode($this->dispatch('/prototipo/explorar', [
            'cenario' => 'ativo',
            'q' => '<script>alert(1)</script>',
            '__jzl_fragment' => '1',
        ]));
        self::assertStringNotContainsString('<script>alert(1)</script>', $escaped['html']);
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $escaped['html']);
    }

    public function testDetailsAndHistoryExposeCorrectHeadingAndNavigationSemantics(): void
    {
        $details = $this->decode($this->dispatch('/prototipo/titulo/orbita-nove', [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ]));
        self::assertTrue($details['contentOwnsHeading']);
        self::assertSame(1, substr_count($details['html'], '<h1'));
        self::assertStringContainsString('<h1>Órbita Nove</h1>', $details['html']);

        $history = $this->decode($this->dispatch('/prototipo/perfil/historico', [
            'cenario' => 'ativo',
            'tipo' => 'filmes',
            '__jzl_fragment' => '1',
        ]));
        $profile = array_values(array_filter($history['navigation'], static fn (array $item): bool => $item['key'] === 'profile'))[0];
        self::assertTrue($profile['active']);
        self::assertFalse($profile['current']);
        self::assertStringContainsString('name="tipo" value="filmes"', $history['html']);
        self::assertStringContainsString('action="/prototipo/perfil/historico"', $history['html']);
    }

    public function testUnknownTitleKeepsAJson404ForFragmentRequests(): void
    {
        $response = $this->dispatch('/prototipo/titulo/nao-existe', [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ]);
        $payload = $this->decode($response);

        self::assertSame(404, $response->status());
        self::assertSame(['version' => 1, 'error' => 'not_found'], $payload);
        self::assertStringNotContainsString('<html', strtolower($response->body()));
    }

    public function testJavaScriptHasBoundedNavigationAndIdempotentPageInitialization(): void
    {
        $navigation = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype-navigation.js');
        $interactions = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype.js');
        $controller = (string) file_get_contents(dirname(__DIR__) . '/app/Controllers/PrototypeController.php');

        foreach ([
            'AbortController',
            'requestSequence',
            'sequence !== requestSequence',
            'requestTimeout',
            'popstate',
            'pushState',
            'replaceState',
            'checkValidity',
            'credentials: \'same-origin\'',
            'response.redirected',
            'invalid-fragment-contract',
            'data-jzl-native-navigation',
            'window.location.assign',
            'showFailure',
            'scrollPositions.set(currentContentUrl.href, window.scrollY)',
        ] as $required) {
            self::assertStringContainsString($required, $navigation);
        }
        self::assertStringNotContainsString('eval(', $navigation . $interactions);
        self::assertStringNotContainsString('document.body.innerHTML', $navigation);
        self::assertStringNotContainsString('document.documentElement.innerHTML', $navigation);
        self::assertStringContainsString('new WeakSet()', $interactions);
        self::assertStringContainsString("document.addEventListener('jzl:initialize'", $interactions);
        self::assertStringContainsString("lifecycle('initialize', { root: region })", $navigation);
        self::assertSame(1, substr_count($controller, '$this->fixtures->forScenario($scenario)'));
        self::assertStringContainsString("if (\$pageKey === 'home')", $controller);
    }

    /** @param array<string, mixed> $query */
    private function dispatch(string $path, array $query): Response
    {
        $request = new Request(
            queryParams: $query,
            server: ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path],
        );
        $session = new Session(false);
        $app = [
            'request' => $request,
            'view' => new View(dirname(__DIR__) . '/resources/views'),
            'session' => $session,
            'csrf' => new Csrf($session),
            'validator' => new Validator(),
            'config' => ['name' => 'JZL Movies'],
            'router' => new Router(),
        ];
        /** @var Router $router */
        $router = require dirname(__DIR__) . '/routes/web.php';

        return $router->dispatch($request);
    }

    /** @return array<string, mixed> */
    private function decode(Response $response): array
    {
        return json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
    }
}
