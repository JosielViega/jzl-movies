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

final class PrototypeNavigationTest extends TestCase
{
    /** @return iterable<string,array{string,string,string}> */
    public static function pages(): iterable
    {
        yield 'home' => ['/prototipo', 'Início', 'Início experimental — JZL Movies'];
        yield 'explore' => ['/prototipo/explorar', 'Explorar', 'Explorar — JZL Movies'];
        yield 'library' => ['/prototipo/minha-lista', 'Minha Lista', 'Minha Lista — JZL Movies'];
        yield 'releases' => ['/prototipo/lancamentos', 'Lançamentos', 'Lançamentos — JZL Movies'];
        yield 'profile' => ['/prototipo/perfil', 'Perfil', 'Perfil demonstrativo — JZL Movies'];
    }

    #[DataProvider('pages')]
    public function testEachPageReturnsSuccessWithSemanticTitlesAndCurrentDestination(
        string $path,
        string $heading,
        string $documentTitle,
    ): void {
        $response = $this->dispatch($path, 'ativo');
        $body = $response->body();

        self::assertSame(200, $response->status());
        self::assertStringContainsString('<title>' . $documentTitle . '</title>', $body);
        self::assertStringContainsString('<h1>' . $heading . '</h1>', $body);
        self::assertSame(in_array($path, ['/prototipo/minha-lista', '/prototipo/lancamentos'], true) ? 3 : 2, substr_count($body, 'aria-current="page"'));
        self::assertSame(2, substr_count($body, 'href="' . $path . '?cenario=ativo" aria-current="page"'));
        self::assertStringContainsString('action="' . $path . '"', $body);
    }

    public function testAllDestinationsRemainAccessibleAndPreserveNewUserScenario(): void
    {
        $body = $this->dispatch('/prototipo/minha-lista', 'novo')->body();
        $destinations = [
            '/prototipo?cenario=novo',
            '/prototipo/explorar?cenario=novo',
            '/prototipo/minha-lista?cenario=novo',
            '/prototipo/lancamentos?cenario=novo',
            '/prototipo/perfil?cenario=novo',
        ];

        foreach ($destinations as $destination) {
            self::assertStringContainsString('href="' . $destination . '"', $body);
        }

        self::assertStringNotContainsString('aria-disabled', $body);
        self::assertStringContainsString('<option value="novo" selected>', $body);
        self::assertStringContainsString('Sua coleção ainda está vazia.', $body);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=novo">Explorar títulos</a>', $body);
    }

    public function testSelectorStaysOnCurrentPageAndInvalidScenariosFallBackSafely(): void
    {
        $upToDate = $this->dispatch('/prototipo/lancamentos', 'em-dia')->body();
        $invalidScalar = $this->dispatch('/prototipo/perfil', '<script>alert(1)</script>')->body();
        $invalidArray = $this->dispatch('/prototipo/explorar', ['novo'])->body();

        self::assertStringContainsString('action="/prototipo/lancamentos"', $upToDate);
        self::assertStringContainsString('<option value="em-dia" selected>', $upToDate);

        foreach ([$invalidScalar, $invalidArray] as $body) {
            self::assertStringContainsString('<option value="ativo" selected>', $body);
            self::assertStringContainsString('?cenario=ativo', $body);
        }

        self::assertStringNotContainsString('&lt;script&gt;', $invalidScalar);
        self::assertStringNotContainsString('alert(1)', $invalidScalar);
    }

    public function testIndependentPagesRenderUsefulEmptyAndUpToDateStates(): void
    {
        $newReleases = $this->dispatch('/prototipo/lancamentos', 'novo')->body();
        $upToDateReleases = $this->dispatch('/prototipo/lancamentos', 'em-dia')->body();
        $profile = $this->dispatch('/prototipo/perfil', 'ativo')->body();

        self::assertStringContainsString('Sua coleção não tem lançamentos pessoais pertinentes.', $newReleases);
        self::assertStringContainsString('Nesta semana', $upToDateReleases);
        self::assertStringNotContainsString('Disponíveis recentemente', $upToDateReleases);
        self::assertStringContainsString('Identidade demonstrativa', $profile);
        self::assertStringContainsString('Tempo conhecido assistido', $profile);
        self::assertStringContainsString('Assistidos recentemente', $profile);
    }

    public function testHistoryIsAProfileSubpageWithoutReplacingTheFiveDestinations(): void
    {
        $body = $this->dispatch('/prototipo/perfil/historico', 'ativo')->body();

        self::assertStringContainsString('<h1>Histórico</h1>', $body);
        self::assertGreaterThanOrEqual(3, substr_count($body, 'href="/prototipo/perfil?cenario=ativo"'));
        self::assertStringNotContainsString('href="/prototipo/perfil?cenario=ativo" aria-current="page"', $body);
        foreach (['Início', 'Explorar', 'Minha Lista', 'Lançamentos', 'Perfil'] as $label) {
            self::assertGreaterThanOrEqual(2, substr_count($body, '<span>' . $label . '</span>'));
        }
    }

    public function testUnknownPrototypeRouteRemainsNotFound(): void
    {
        $response = $this->dispatch('/prototipo/nao-existe', 'ativo');

        self::assertSame(404, $response->status());
        self::assertStringContainsString('Page not found', $response->body());
    }

    public function testPagesUseOnlyLocalAssetsAndKeepSharedPrototypeFeatures(): void
    {
        foreach (array_column(iterator_to_array(self::pages()), 0) as $path) {
            $body = $this->dispatch($path, 'ativo')->body();

            self::assertStringNotContainsString('https://', $body);
            self::assertStringNotContainsString('http://', $body);
            self::assertStringContainsString('/assets/css/prototype.css', $body);
            self::assertStringContainsString('/assets/js/prototype.js', $body);
            self::assertStringContainsString('Dados fictícios', $body);
            self::assertStringContainsString('aria-live="polite"', $body);
        }

        self::assertStringContainsString('data-watch-toggle', $this->dispatch('/prototipo', 'ativo')->body());
    }

    private function dispatch(string $path, mixed $scenario): Response
    {
        $request = new Request(
            queryParams: ['cenario' => $scenario],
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
}
