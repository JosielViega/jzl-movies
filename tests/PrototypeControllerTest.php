<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\Request;
use App\Core\View;
use PHPUnit\Framework\TestCase;

final class PrototypeControllerTest extends TestCase
{
    public function testActiveScenarioIsDefaultAndRendersSectionsInExpectedOrder(): void
    {
        $body = $this->render();
        $headings = [
            '<h2 id="proximos-episodios-heading">Próximos episódios</h2>',
            '<h2 id="quero-assistir-heading">Quero assistir</h2>',
            '<h2 id="lancamentos-heading">Próximos lançamentos</h2>',
            '<h2 id="recentes-heading">Disponíveis recentemente</h2>',
            '<h2 id="em-alta-heading">Em alta</h2>',
            '<h2 id="explorar-heading">Explorar</h2>',
        ];

        self::assertSame(200, $this->response()->status());
        self::assertStringContainsString('<option value="ativo" selected>', $body);
        self::assertStringContainsString('data-watch-toggle', $body);
        self::assertStringContainsString('Ver mais 2 em Assistindo', $body);
        self::assertStringContainsString('categoria=assistindo&amp;tipo=todos&amp;ordem=atividade', $body);

        $previousPosition = -1;
        foreach ($headings as $heading) {
            $position = strpos($body, $heading);
            self::assertNotFalse($position, sprintf('Seção ausente: %s', $heading));
            self::assertGreaterThan($previousPosition, $position, sprintf('Ordem incorreta: %s', $heading));
            $previousPosition = $position;
        }
    }

    public function testNewUserScenarioOmitsPersonalSectionsAndPrioritizesDiscovery(): void
    {
        $body = $this->render('novo');

        self::assertStringContainsString('Comece pelas histórias que chamam sua atenção.', $body);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=novo">Explorar títulos</a>', $body);
        self::assertStringNotContainsString('id="proximos-episodios-heading"', $body);
        self::assertStringNotContainsString('id="quero-assistir-heading"', $body);
        self::assertStringNotContainsString('id="lancamentos-heading"', $body);
        self::assertStringNotContainsString('id="recentes-heading"', $body);
        self::assertStringNotContainsString('data-watch-toggle', $body);
        self::assertStringContainsString('href="/prototipo/minha-lista?cenario=novo"', $body);
        self::assertStringContainsString('href="/prototipo/lancamentos?cenario=novo"', $body);
        self::assertTrue(
            strpos($body, '<h2 id="em-alta-heading">Em alta</h2>')
            < strpos($body, '<h2 id="explorar-heading">Explorar</h2>'),
        );
    }

    public function testUpToDateScenarioShowsCompactStatusWithoutPendingEpisodes(): void
    {
        $body = $this->render('em-dia');

        self::assertStringContainsString('Episódios em dia', $body);
        self::assertStringContainsString('Quero assistir', $body);
        self::assertStringContainsString('Próximos lançamentos', $body);
        self::assertStringNotContainsString('id="recentes-heading"', $body);
        self::assertStringNotContainsString('data-watch-toggle', $body);
        self::assertStringNotContainsString('prototype-episode-card', $body);
    }

    public function testInvalidScalarAndArrayScenarioFallBackToActiveWithoutReflection(): void
    {
        $invalidScalar = $this->render('<script>alert(1)</script>');
        $invalidArray = $this->render(['novo']);

        foreach ([$invalidScalar, $invalidArray] as $body) {
            self::assertStringContainsString('<option value="ativo" selected>', $body);
            self::assertStringContainsString('Próximos episódios', $body);
        }

        self::assertStringNotContainsString('&lt;script&gt;', $invalidScalar);
        self::assertStringNotContainsString('alert(1)', $invalidScalar);
    }

    public function testPreservesAccessibleActionsFallbacksAndLocalOnlyAssets(): void
    {
        $body = $this->render('ativo');

        self::assertStringNotContainsString('https://', $body);
        self::assertStringNotContainsString('http://', $body);
        self::assertStringContainsString('/assets/css/prototype.css', $body);
        self::assertStringContainsString('/assets/js/prototype.js', $body);
        self::assertStringContainsString('role="progressbar"', $body);
        self::assertStringContainsString('data-watch-toggle aria-pressed="false" disabled', $body);
        self::assertStringContainsString('prototype-release-card__art is-missing', $body);
        self::assertStringContainsString('prototype-poster-card__art is-missing', $body);
        self::assertStringNotContainsString('src=""', $body);
        self::assertStringContainsString('aria-live="polite"', $body);
        self::assertStringContainsString('Controle de demonstração', $body);
        self::assertStringContainsString('18 de dezembro de 2026', $body);
    }

    private function response(mixed $scenario = null, bool $includeScenario = false): \App\Core\Response
    {
        $query = $includeScenario ? ['cenario' => $scenario] : [];
        $controller = new PrototypeController(
            new Request(queryParams: $query),
            new View(dirname(__DIR__) . '/resources/views'),
        );

        return $controller->index();
    }

    private function render(mixed $scenario = null): string
    {
        return $this->response($scenario, func_num_args() > 0)->body();
    }
}
