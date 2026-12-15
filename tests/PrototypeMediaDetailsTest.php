<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Prototype\MediaDetailsFixtures;
use App\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PrototypeMediaDetailsTest extends TestCase
{
    /** @return iterable<string,array{string,string,string}> */
    public static function mediaTypes(): iterable
    {
        yield 'movie' => ['depois-do-sol', 'Depois do Sol', 'Filme'];
        yield 'series' => ['orbita-nove', 'Órbita Nove', 'Série'];
        yield 'anime' => ['kintsugi-sete', 'Kintsugi 7', 'Anime'];
    }

    #[DataProvider('mediaTypes')]
    public function testValidMovieSeriesAndAnimeDetails(string $id, string $title, string $type): void
    {
        $response = $this->dispatch('/prototipo/titulo/' . $id, 'ativo');
        $body = $response->body();

        self::assertSame(200, $response->status());
        self::assertStringContainsString('<title>' . $title . ' — JZL Movies</title>', $body);
        self::assertStringContainsString('<h1>' . $title . '</h1>', $body);
        self::assertStringContainsString($type . ' <span aria-hidden="true">·</span>', $body);
        self::assertStringContainsString('action="/prototipo/titulo/' . $id . '"', $body);
        self::assertSame(0, substr_count($body, 'aria-current="page"'));
    }

    public function testEveryKnownFixtureHasAReachableDetailAndHomeLinksPreserveScenario(): void
    {
        foreach ((new MediaDetailsFixtures())->ids() as $id) {
            self::assertSame(200, $this->dispatch('/prototipo/titulo/' . $id, 'ativo')->status(), $id);
        }

        $pages = ['/prototipo', '/prototipo/explorar', '/prototipo/minha-lista', '/prototipo/lancamentos'];
        $combined = '';
        foreach ($pages as $page) {
            $combined .= $this->dispatch($page, 'ativo')->body();
        }
        $combined .= $this->dispatch('/prototipo/minha-lista', 'ativo', ['categoria' => 'assistidos'])->body();

        foreach ((new MediaDetailsFixtures())->ids() as $id) {
            self::assertStringContainsString('/prototipo/titulo/' . $id . '?cenario=ativo', $combined, $id);
        }

        self::assertStringContainsString('/prototipo/titulo/atlas-vermelho?cenario=novo', $this->dispatch('/prototipo/explorar', 'novo')->body());
    }

    public function testUnknownIdReturnsNotFoundAndInvalidScenarioFallsBackSafely(): void
    {
        self::assertSame(404, $this->dispatch('/prototipo/titulo/nao-existe', 'ativo')->status());

        $body = $this->dispatch('/prototipo/titulo/orbita-nove', '<script>alert(1)</script>')->body();
        self::assertStringContainsString('<option value="ativo" selected>', $body);
        self::assertStringContainsString('/prototipo?cenario=ativo', $body);
        self::assertStringNotContainsString('alert(1)', $body);
    }

    public function testFutureAndUnknownItemsHaveNoWatchAction(): void
    {
        $futureMovie = $this->dispatch('/prototipo/titulo/mare-de-vidro', 'ativo')->body();
        $futureEpisodes = $this->dispatch('/prototipo/titulo/orbita-nove', 'ativo')->body();
        $unknownEpisodes = $this->dispatch('/prototipo/titulo/sinal-de-inverno', 'ativo')->body();

        self::assertStringContainsString('Disponível após a estreia', $futureMovie);
        self::assertStringNotContainsString('data-movie-watch-toggle', $futureMovie);
        self::assertMatchesRegularExpression('/id="orbita-nove-t2e6"[^>]*data-availability="future"[\s\S]*?Disponível após a exibição[\s\S]*?<\/article>/', $futureEpisodes);
        self::assertMatchesRegularExpression('/id="sinal-de-inverno-t2e1"[^>]*data-availability="unknown"[\s\S]*?Exibição não confirmada[\s\S]*?<\/article>/', $unknownEpisodes);
    }

    public function testSeasonMarkupSupportsProgressiveEnhancementAndLocalActions(): void
    {
        $body = $this->dispatch('/prototipo/titulo/orbita-nove', 'ativo')->body();

        self::assertSame(2, substr_count($body, 'data-season-select='));
        self::assertSame(2, substr_count($body, 'data-season-panel='));
        self::assertStringNotContainsString(' data-season-panel="1" hidden', $body);
        self::assertStringNotContainsString(' data-season-panel="2" hidden', $body);
        self::assertStringContainsString('data-season-progress', $body);
        self::assertStringContainsString('data-detail-episode-toggle', $body);
        self::assertStringContainsString('is-next', $body);
        self::assertStringContainsString('data-initial-season="2"', $body);
        self::assertStringContainsString('id="season-tab-2" type="button" role="tab" aria-selected="true"', $body);
        self::assertStringContainsString('Próximo: Temporada 2 · Episódio 5 — A cidade que dorme.', $body);
        self::assertStringContainsString('media-episode-card__image', $body);
        self::assertStringNotContainsString('Ver detalhes do episódio', $body);
        self::assertStringNotContainsString('href="#orbita-nove-', $body);
    }

    public function testScenarioInitialStatesAndMissingImageFallbackAreRendered(): void
    {
        $new = $this->dispatch('/prototipo/titulo/depois-do-sol', 'novo')->body();
        $upToDate = $this->dispatch('/prototipo/titulo/orbita-nove', 'em-dia')->body();
        $missing = $this->dispatch('/prototipo/titulo/arquivo-fantasma', 'ativo')->body();

        self::assertStringContainsString('data-collection-toggle aria-pressed="false"', $new);
        self::assertStringContainsString('data-movie-watch-toggle aria-pressed="false"', $new);
        self::assertStringContainsString('Nenhum episódio disponível pendente.', $upToDate);
        self::assertStringContainsString('media-detail__poster is-missing', $missing);
        self::assertStringNotContainsString('src=""', $missing);
    }

    public function testInitialLibraryCategoryMatchesTheSharedProjection(): void
    {
        $activeSeries = $this->dispatch('/prototipo/titulo/orbita-nove', 'ativo')->body();
        $upToDateSeries = $this->dispatch('/prototipo/titulo/orbita-nove', 'em-dia')->body();
        $completedSeries = $this->dispatch('/prototipo/titulo/atlas-vermelho', 'em-dia')->body();
        $outsideCollection = $this->dispatch('/prototipo/titulo/cidade-suspensa', 'ativo')->body();
        $newMovie = $this->dispatch('/prototipo/titulo/depois-do-sol', 'novo')->body();

        self::assertStringContainsString('data-in-collection="true"', $activeSeries);
        self::assertStringContainsString('Assistindo · 1 episódio pendente', $activeSeries);
        self::assertStringContainsString('Assistindo · Em dia', $upToDateSeries);
        self::assertStringContainsString('Assistidos · Concluído', $completedSeries);
        self::assertStringContainsString('Fora da Minha Lista', $outsideCollection);
        self::assertStringContainsString('data-in-collection="false"', $newMovie);
        self::assertStringContainsString('data-movie-watched="false"', $newMovie);
    }

    public function testJavaScriptClassificationUsesTheSameLabelsAndPriorityAsPhp(): void
    {
        $script = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype.js');
        $unstartedPosition = strpos($script, "if (watched.length === 0)");
        $completedPosition = strpos($script, "else if (isCompleted)");

        self::assertNotFalse($unstartedPosition);
        self::assertNotFalse($completedPosition);
        self::assertLessThan($completedPosition, $unstartedPosition);
        self::assertStringContainsString("Assistindo · Em dia", $script);
        self::assertStringContainsString("Assistindo · Disponibilidade não confirmada", $script);
        self::assertStringContainsString("Assistidos · Concluído", $script);
        self::assertStringNotContainsString('Assistindo · 0 episódios pendentes', $script);
    }

    public function testDetailsRemainLocalAndContainNoRatingsOrPersonalReviews(): void
    {
        foreach ((new MediaDetailsFixtures())->ids() as $id) {
            $body = $this->dispatch('/prototipo/titulo/' . $id, 'ativo')->body();
            self::assertStringNotContainsString('https://', $body);
            self::assertStringNotContainsString('http://', $body);
            self::assertStringNotContainsString('avaliação', mb_strtolower($body));
            self::assertStringNotContainsString('rating', mb_strtolower($body));
            self::assertStringContainsString('/assets/css/prototype.css', $body);
            self::assertStringContainsString('/assets/js/prototype.js', $body);
        }
    }

    /** @param array<string,mixed> $query */
    private function dispatch(string $path, mixed $scenario, array $query = []): Response
    {
        $request = new Request(
            queryParams: ['cenario' => $scenario, ...$query],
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
