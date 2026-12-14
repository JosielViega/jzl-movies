<?php

declare(strict_types=1);

namespace Tests;

use App\Controllers\PrototypeController;
use App\Core\View;
use PHPUnit\Framework\TestCase;

final class PrototypeControllerTest extends TestCase
{
    private PrototypeController $controller;

    protected function setUp(): void
    {
        $this->controller = new PrototypeController(new View(dirname(__DIR__) . '/resources/views'));
    }

    public function testRendersExperimentalHomeWithExpectedComponents(): void
    {
        $response = $this->controller->index();

        self::assertSame(200, $response->status());
        self::assertStringContainsString('JZL Movies', $response->body());
        self::assertStringContainsString('Próximos episódios', $response->body());
        self::assertStringNotContainsString('Encontrar. Adicionar.', $response->body());
        self::assertStringContainsString('Quero assistir', $response->body());
        self::assertStringContainsString('Explorar', $response->body());
        self::assertStringContainsString('data-watch-toggle', $response->body());
        self::assertStringContainsString('prototype-bottom-nav', $response->body());
    }

    public function testUsesOnlyLocalAssetsAndMarksDemonstrativeContent(): void
    {
        $body = $this->controller->index()->body();

        self::assertStringNotContainsString('https://', $body);
        self::assertStringNotContainsString('http://', $body);
        self::assertStringContainsString('/assets/css/prototype.css', $body);
        self::assertStringContainsString('/assets/js/prototype.js', $body);
        self::assertStringContainsString('Dados fictícios', $body);
        self::assertStringContainsString('sem persistência', $body);
    }

    public function testIncludesEscapedImageFallbackAndAccessibleControls(): void
    {
        $body = $this->controller->index()->body();

        self::assertStringContainsString('prototype-image-fallback', $body);
        self::assertStringNotContainsString('imagem-ausente.svg', $body);
        self::assertStringContainsString('prototype-poster-card__art is-missing', $body);
        self::assertSame(9, substr_count($body, 'data-prototype-image'));
        self::assertStringContainsString('aria-live="polite"', $body);
        self::assertStringContainsString('type="button"', $body);
        self::assertStringContainsString('role="progressbar"', $body);
        self::assertStringContainsString('aria-valuenow="68"', $body);
        self::assertStringContainsString('data-watch-toggle aria-pressed="false" disabled', $body);
        self::assertStringContainsString('aria-disabled="true"', $body);
    }
}
