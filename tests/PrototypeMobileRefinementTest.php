<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\Request;
use App\Core\View;
use PHPUnit\Framework\TestCase;

final class PrototypeMobileRefinementTest extends TestCase
{
    public function testSharedPanelsStartCollapsedAndWorkWithoutJavaScript(): void
    {
        foreach (['explore', 'library', 'releases', 'history'] as $page) {
            $body = $this->render($page, ['cenario' => 'ativo']);

            self::assertStringContainsString('<details class="prototype-filter-panel">', $body, $page);
            self::assertStringContainsString('prototype-filter-panel__summary', $body, $page);
            self::assertStringNotContainsString('<details class="prototype-filter-panel" open>', $body, $page);
        }

        $script = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype.js');
        self::assertStringNotContainsString('prototype-filter-panel', $script);
    }

    public function testInvalidSearchOpensPanelAndDoesNotReflectInput(): void
    {
        $body = $this->render('explore', ['cenario' => 'ativo', 'q' => ['<script>alert(1)</script>']]);

        self::assertStringContainsString('<details class="prototype-filter-panel" open>', $body);
        self::assertStringContainsString('Corrija a busca para continuar', $body);
        self::assertStringContainsString('Use um texto válido para pesquisar.', $body);
        self::assertStringNotContainsString('alert(1)', $body);
    }

    public function testValidatedFiltersRemainVisibleInCollapsedSummaries(): void
    {
        $explore = $this->render('explore', [
            'cenario' => 'ativo',
            'q' => 'sinal',
            'tipo' => 'series',
            'genero' => 'misterio',
            'ano' => '2025',
            'ordem' => 'recentes',
        ]);
        $library = $this->render('library', [
            'cenario' => 'ativo',
            'categoria' => 'assistindo',
            'tipo' => 'animes',
            'ordem' => 'titulo',
        ]);

        self::assertStringContainsString('“sinal” · Séries · Mistério · 2025 · Ano de lançamento — mais recentes', $explore);
        self::assertStringContainsString('aria-label="5 controles ativos">5</span>', $explore);
        self::assertStringContainsString('<small>Animes · Título</small>', $library);
        self::assertStringContainsString('aria-label="2 controles ativos">2</span>', $library);
        self::assertStringContainsString('<input type="hidden" name="tipo" value="animes">', $library);
    }

    public function testDefaultAndNonDefaultSortIndicatorsAreDistinct(): void
    {
        $default = $this->render('library', ['cenario' => 'ativo']);
        $sorted = $this->render('library', ['cenario' => 'ativo', 'ordem' => 'titulo']);

        self::assertStringNotContainsString('controle ativo', $default);
        self::assertStringContainsString('aria-label="1 controle ativo">1</span>', $sorted);
        self::assertStringContainsString('<option value="titulo" selected>', $sorted);
    }

    public function testPosterCardsRemoveRedundantCategoryButPreserveImportantStatesAndFallback(): void
    {
        $planned = $this->render('library', ['cenario' => 'ativo']);
        $watching = $this->render('library', ['cenario' => 'ativo', 'categoria' => 'assistindo']);
        $watched = $this->render('library', ['cenario' => 'ativo', 'categoria' => 'assistidos']);

        self::assertStringNotContainsString('prototype-poster-card__state">Quero assistir</span>', $planned);
        self::assertStringContainsString('Disponibilidade não confirmada', $planned);
        self::assertStringContainsString('prototype-poster-card__art is-missing', $planned);
        self::assertStringContainsString('episódio pendente', $watching);
        self::assertStringContainsString('Assistido', $watched);
        self::assertStringNotContainsString('· Fictício', $planned . $watching . $watched);
    }

    public function testSharedNavigationAssetsAndDetailActionsRemainPresent(): void
    {
        $detail = $this->render('media', ['cenario' => 'ativo'], 'orbita-nove');
        $profile = $this->render('profile', ['cenario' => 'ativo']);

        self::assertSame(2, substr_count($detail, 'data-season-select='));
        self::assertStringContainsString('data-collection-toggle', $detail);
        self::assertStringContainsString('data-detail-episode-toggle', $detail);
        self::assertStringContainsString('Ver histórico completo', $profile);
        self::assertStringContainsString('prototype-icon-search', $profile);
        self::assertStringNotContainsString('https://', $detail . $profile);
    }

    /** @param array<string, mixed> $query */
    private function render(string $page, array $query, ?string $mediaId = null): string
    {
        $controller = new PrototypeController(
            new Request(queryParams: $query),
            new View(dirname(__DIR__) . '/resources/views'),
        );

        return match ($page) {
            'explore' => $controller->explore()->body(),
            'library' => $controller->library()->body(),
            'releases' => $controller->releases()->body(),
            'history' => $controller->history()->body(),
            'profile' => $controller->profile()->body(),
            'media' => $controller->media((string) $mediaId)->body(),
            default => self::fail('Página de teste desconhecida: ' . $page),
        };
    }
}
