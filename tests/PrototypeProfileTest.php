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

final class PrototypeProfileTest extends TestCase
{
    public function testActiveProfileRendersIdentityExactStatisticsAndRecentTitles(): void
    {
        $body = $this->dispatch('ativo')->body();

        self::assertStringContainsString('Josie Demo', $body);
        self::assertStringContainsString('@josie-demo', $body);
        self::assertStringContainsString('9 h 57 min', $body);
        self::assertStringContainsString('<dt>Filmes assistidos</dt><dd>1</dd>', $body);
        self::assertStringContainsString('<dt>Séries concluídas</dt><dd>0</dd>', $body);
        self::assertStringContainsString('<dt>Animes concluídos</dt><dd>0</dd>', $body);
        self::assertStringContainsString('<dt>Episódios assistidos</dt><dd>11</dd>', $body);
        self::assertSame(6, substr_count($body, '<article class="prototype-poster-card">'));
        self::assertStringContainsString('href="/prototipo/perfil/historico?cenario=ativo&amp;tipo=todos"', $body);
    }

    public function testUpToDateProfileUsesSharedCompletionAndDurationProjection(): void
    {
        $body = $this->dispatch('em-dia')->body();

        self::assertStringContainsString('13 h 37 min', $body);
        self::assertStringContainsString('<dt>Séries concluídas</dt><dd>1</dd>', $body);
        self::assertStringContainsString('<dt>Episódios assistidos</dt><dd>16</dd>', $body);
        self::assertStringContainsString('14 de séries · 2 de animes', $body);
    }

    public function testNewProfileKeepsIdentityAndZeroStatsWithoutInventedShelf(): void
    {
        $body = $this->dispatch('novo')->body();

        self::assertStringContainsString('Josie Demo', $body);
        self::assertStringContainsString('0 min', $body);
        self::assertStringContainsString('<dt>Filmes assistidos</dt><dd>0</dd>', $body);
        self::assertStringContainsString('Ainda não há registros assistidos neste cenário.', $body);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=novo">Explorar títulos</a>', $body);
        self::assertStringContainsString('/prototipo/perfil/historico?cenario=novo&amp;tipo=todos', $body);
        self::assertStringNotContainsString('<article class="prototype-poster-card">', $body);
        self::assertStringNotContainsString('prototype-profile-cover__posters', $body);
    }

    public function testProfileUsesOnlyLocalImagesAndNoFakeSocialActions(): void
    {
        $body = $this->dispatch('ativo')->body();

        self::assertStringNotContainsString('https://', $body);
        self::assertStringNotContainsString('http://', $body);
        self::assertStringNotContainsString('Editar perfil', $body);
        self::assertStringNotContainsString('>Seguir</button>', $body);
        self::assertStringContainsString('Indicadores sociais demonstrativos, sem relacionamentos funcionais.', $body);
        self::assertLessThanOrEqual(4, substr_count($body, 'prototype-profile-cover__posters') === 1 ? substr_count(explode('</div>', explode('prototype-profile-cover__posters', $body, 2)[1], 2)[0], '<img') : 0);
    }

    private function dispatch(mixed $scenario): Response
    {
        $request = new Request(queryParams: ['cenario'=>$scenario], server: ['REQUEST_METHOD'=>'GET','REQUEST_URI'=>'/prototipo/perfil']);
        $session = new Session(false);
        $app = ['request'=>$request,'view'=>new View(dirname(__DIR__) . '/resources/views'),'session'=>$session,'csrf'=>new Csrf($session),'validator'=>new Validator(),'config'=>['name'=>'JZL Movies'],'router'=>new Router()];
        /** @var Router $router */
        $router = require dirname(__DIR__) . '/routes/web.php';
        return $router->dispatch($request);
    }
}
