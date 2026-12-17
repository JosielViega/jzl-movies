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
use PHPUnit\Framework\TestCase;

final class PrototypeLibraryTest extends TestCase
{
    public function testDefaultLibraryShowsCountsAndPlannedItems(): void
    {
        $body = $this->dispatch(['cenario' => 'ativo'])->body();

        self::assertStringContainsString('<strong>Filtros</strong>', $body);
        self::assertStringContainsString('<small>Todos · Última atividade</small>', $body);
        self::assertStringNotContainsString('Biblioteca demonstrativa · categorias calculadas pelo acompanhamento local', $body);
        self::assertStringNotContainsString('Histórias organizadas pelo seu acompanhamento.', $body);
        self::assertStringContainsString('aria-label="3 conteúdos">3</strong>', $body);
        self::assertStringContainsString('aria-label="5 conteúdos">5</strong>', $body);
        self::assertStringContainsString('aria-label="1 conteúdo">1</strong>', $body);
        self::assertSame(3, substr_count($body, '<article class="prototype-poster-card">'));
        self::assertStringContainsString('Farol de Névoa', $body);
        self::assertStringContainsString('Disponibilidade não confirmada', $body);
        self::assertStringContainsString('Maré de Vidro', $body);
        self::assertStringContainsString('Depois do Sol', $body);
        self::assertStringNotContainsString('Sinal de Inverno', $body);
    }

    public function testCombinedFiltersAndOrderPreserveValidQueryValues(): void
    {
        $body = $this->dispatch([
            'cenario' => 'ativo',
            'categoria' => 'assistindo',
            'tipo' => 'animes',
            'ordem' => 'titulo',
        ])->body();

        self::assertSame(1, substr_count($body, '<article class="prototype-poster-card">'));
        self::assertStringContainsString('Kintsugi 7', $body);
        self::assertStringNotContainsString('Órbita Nove</a></h3>', $body);
        self::assertStringContainsString('categoria=assistidos&amp;tipo=animes&amp;ordem=titulo', $body);
        self::assertStringContainsString('categoria=assistindo&amp;tipo=filmes&amp;ordem=titulo', $body);
        self::assertStringContainsString('<option value="titulo" selected>', $body);
        self::assertStringContainsString('<input type="hidden" name="categoria" value="assistindo">', $body);
        self::assertStringContainsString('<input type="hidden" name="tipo" value="animes">', $body);
        self::assertStringContainsString('<input type="hidden" name="ordem" value="titulo">', $body);
    }

    public function testInvalidAndArrayParametersFallBackWithoutReflection(): void
    {
        $body = $this->dispatch([
            'cenario' => 'ativo',
            'categoria' => '<script>alert(1)</script>',
            'tipo' => ['animes'],
            'ordem' => 'invalida',
        ])->body();

        self::assertStringContainsString('categoria=quero-assistir&amp;tipo=todos&amp;ordem=atividade', $body);
        self::assertStringContainsString('<option value="atividade" selected>', $body);
        self::assertStringNotContainsString('alert(1)', $body);
        self::assertStringNotContainsString('&lt;script&gt;', $body);
    }

    public function testCollectionAndTypeEmptyStatesAreDistinct(): void
    {
        $newUser = $this->dispatch(['cenario' => 'novo'])->body();
        $filterEmpty = $this->dispatch([
            'cenario' => 'ativo',
            'categoria' => 'assistindo',
            'tipo' => 'filmes',
            'ordem' => 'atividade',
        ])->body();

        self::assertStringContainsString('Sua coleção ainda está vazia.', $newUser);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=novo">Explorar títulos</a>', $newUser);
        self::assertStringContainsString('Filtro sem resultados', $filterEmpty);
        self::assertStringContainsString('Limpar filtro de tipo', $filterEmpty);
        self::assertStringNotContainsString('prototype-library-grid', $filterEmpty);
    }

    public function testUpToDateAndCompletedStatesRemainDifferent(): void
    {
        $watching = $this->dispatch(['cenario' => 'em-dia', 'categoria' => 'assistindo'])->body();
        $watched = $this->dispatch(['cenario' => 'em-dia', 'categoria' => 'assistidos'])->body();

        self::assertStringContainsString('Em dia', $watching);
        self::assertStringContainsString('Órbita Nove', $watching);
        self::assertStringContainsString('Concluído', $watched);
        self::assertStringContainsString('Atlas Vermelho', $watched);
        self::assertStringContainsString('Assistido', $watched);
        self::assertStringContainsString('Último Fotograma', $watched);
    }

    public function testLibraryUsesLocalAssetsValidLinksAndNoEmptyImageSource(): void
    {
        $body = $this->dispatch(['cenario' => 'ativo', 'categoria' => 'assistidos'])->body();

        self::assertStringContainsString('/prototipo/titulo/ultimo-fotograma?cenario=ativo', $body);
        self::assertStringContainsString('prototype-poster-card__art is-missing', $body);
        self::assertStringNotContainsString('src=""', $body);
        self::assertStringNotContainsString('https://', $body);
        self::assertStringNotContainsString('http://', $body);
    }

    public function testDirectlyImpactedEpisodeCountsUseSingular(): void
    {
        $body = $this->dispatchMedia('/prototipo/titulo/sinal-de-inverno', ['cenario' => 'ativo'])->body();

        self::assertStringContainsString('1 episódio · Temporada 2', $body);
        self::assertStringNotContainsString('1 episódios', $body);
    }

    public function testFarolDetailAndLibraryAgreeOnUnknownAvailability(): void
    {
        $library = $this->dispatch(['cenario' => 'ativo'])->body();
        $detail = $this->dispatchMedia('/prototipo/titulo/farol-de-nevoa', ['cenario' => 'ativo'])->body();

        self::assertStringContainsString('Disponibilidade não confirmada', $library);
        self::assertStringContainsString('Série <span aria-hidden="true">·</span> Disponibilidade não confirmada', $detail);
        self::assertStringContainsString('data-release-state="unknown"', $detail);
        self::assertStringContainsString('Quero assistir', $detail);
        self::assertStringNotContainsString('Em exibição', $detail);
    }

    /** @param array<string,mixed> $query */
    private function dispatch(array $query): Response
    {
        return $this->dispatchMedia('/prototipo/minha-lista', $query);
    }

    /** @param array<string,mixed> $query */
    private function dispatchMedia(string $path, array $query): Response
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
}
