<?php

declare(strict_types=1);

/** @var array<int,array{id:string,title:string,episode:string,next:string,progress:int,nextProgress:int,image:string}> $watching */
/** @var array<int,array{title:string,type:string,year:string,image:?string}> $watchlist */
/** @var array<int,array{title:string,type:string,year:string,image:?string}> $explore */
?>
<div class="prototype-page" id="inicio">
    <header class="prototype-topbar">
        <a class="prototype-brand prototype-brand--mobile" href="#inicio" aria-label="JZL Movies — início do protótipo">
            <span class="prototype-brand__mark" aria-hidden="true">J</span>
            <span><strong>JZL</strong><small>Movies</small></span>
        </a>
        <div class="prototype-topbar__meta">
            <span class="prototype-status-dot" aria-hidden="true"></span>
            <h1>Home experimental</h1>
        </div>
    </header>

    <section class="prototype-section prototype-section--episodes" aria-labelledby="proximos-episodios-heading">
        <?php
        $headingId = 'proximos-episodios-heading';
        $heading = 'Próximos episódios';
        $description = '3 séries em andamento';
        require __DIR__ . '/../components/prototype/section-header.php';
        ?>
        <div class="prototype-episode-list" aria-label="Próximos episódios">
            <?php foreach ($watching as $episode): ?>
                <?php require __DIR__ . '/../components/prototype/episode-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="prototype-section" id="quero-assistir" aria-labelledby="quero-assistir-heading">
        <?php
        $headingId = 'quero-assistir-heading';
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
        $headingId = 'explorar-heading';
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
