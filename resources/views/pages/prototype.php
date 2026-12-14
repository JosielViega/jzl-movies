<?php

declare(strict_types=1);

/** @var array<int,array{id:string,title:string,episode:string,next:string,progress:int,nextProgress:int,image:string}> $watching */
/** @var array<int,array{title:string,type:string,year:string,image:string}> $watchlist */
/** @var array<int,array{title:string,type:string,year:string,image:string}> $explore */
?>
<div class="prototype-page" id="inicio">
    <header class="prototype-topbar">
        <a class="prototype-brand prototype-brand--mobile" href="#inicio" aria-label="JZL Movies — início do protótipo">
            <span class="prototype-brand__mark" aria-hidden="true">J</span>
            <span><strong>JZL</strong><small>Movies</small></span>
        </a>
        <div class="prototype-topbar__meta">
            <span class="prototype-status-dot" aria-hidden="true"></span>
            <span>Home experimental</span>
        </div>
    </header>

    <section class="prototype-hero" aria-labelledby="prototype-hero-title">
        <p class="prototype-kicker">Seu próximo capítulo começa aqui</p>
        <h1 id="prototype-hero-title">Encontrar. Adicionar.<br><span>Assistir. Marcar.</span></h1>
        <p>Uma primeira exploração visual para acompanhar histórias sem perder o ritmo.</p>
        <span class="prototype-demo-label">Protótipo local · conteúdo fictício · sem persistência</span>
    </section>

    <section class="prototype-section" aria-labelledby="continuar-heading">
        <?php
        $eyebrow = 'Retome de onde parou';
        $heading = 'Continuar assistindo';
        $description = '3 histórias em andamento';
        require __DIR__ . '/../components/prototype/section-header.php';
        ?>
        <div class="prototype-horizontal-track prototype-horizontal-track--episodes" tabindex="0" aria-label="Títulos em andamento">
            <?php foreach ($watching as $episode): ?>
                <?php require __DIR__ . '/../components/prototype/episode-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="prototype-section" id="quero-assistir" aria-labelledby="quero-assistir-heading">
        <?php
        $eyebrow = 'Sua seleção';
        $heading = 'Quero assistir';
        $description = 'Lista demonstrativa';
        require __DIR__ . '/../components/prototype/section-header.php';
        ?>
        <div class="prototype-horizontal-track prototype-horizontal-track--posters" tabindex="0" aria-label="Lista demonstrativa de títulos">
            <?php foreach ($watchlist as $poster): ?>
                <?php require __DIR__ . '/../components/prototype/poster-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="prototype-section" id="explorar" aria-labelledby="explorar-heading">
        <?php
        $eyebrow = 'Descobertas para hoje';
        $heading = 'Explorar';
        $description = 'Seleção editorial fictícia';
        require __DIR__ . '/../components/prototype/section-header.php';
        ?>
        <div class="prototype-horizontal-track prototype-horizontal-track--posters" tabindex="0" aria-label="Descobertas demonstrativas">
            <?php foreach ($explore as $poster): ?>
                <?php require __DIR__ . '/../components/prototype/poster-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <p class="prototype-demo-footnote">Esta experiência usa apenas dados fictícios em memória. Recarregar a página restaura o estado inicial.</p>
    <div class="prototype-feedback" role="status" aria-live="polite" aria-atomic="true" data-prototype-feedback></div>
</div>
