<?php

declare(strict_types=1);

/** @var string $scenario */
/** @var array<string,string> $scenarioLabels */
/** @var string $referenceDate */
/** @var string $referenceDateLabel */
/** @var array<int,array{id:string,title:string,episode:string,next:string,progress:int,nextProgress:int,image:string}> $watching */
/** @var array<int,array<string,?string>> $watchlist */
/** @var array<int,array<string,?string>> $releases */
/** @var array<int,array<string,?string>> $recent */
/** @var array<int,array<string,?string>> $trending */
/** @var array<int,array<string,?string>> $explore */
$isNewUser = $scenario === 'novo';
$isUpToDate = $scenario === 'em-dia';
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

    <?php if ($isNewUser): ?>
        <section class="prototype-empty-state" aria-labelledby="boas-vindas-heading">
            <div>
                <p>Controle de demonstração · <?= e($scenarioLabels[$scenario]) ?></p>
                <h2 id="boas-vindas-heading">Comece pelas histórias que chamam sua atenção.</h2>
            </div>
            <a href="#explorar">Explorar títulos</a>
        </section>
    <?php elseif ($isUpToDate): ?>
        <section class="prototype-status-card" aria-labelledby="episodios-em-dia-heading">
            <span aria-hidden="true">✓</span>
            <div>
                <h2 id="episodios-em-dia-heading">Episódios em dia</h2>
                <p>Não há episódios pendentes neste cenário demonstrativo.</p>
            </div>
        </section>
    <?php else: ?>
        <section class="prototype-section prototype-section--episodes" aria-labelledby="proximos-episodios-heading">
            <?php
            $headingId = 'proximos-episodios-heading';
            $heading = 'Próximos episódios';
            $description = count($watching) . ' séries em andamento';
            require __DIR__ . '/../components/prototype/section-header.php';
            ?>
            <div class="prototype-episode-list" aria-label="Próximos episódios">
                <?php foreach ($watching as $episode): ?>
                    <?php require __DIR__ . '/../components/prototype/episode-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$isNewUser): ?>
        <?php
        $posterSection = [
            'id' => 'quero-assistir',
            'heading' => 'Quero assistir',
            'description' => 'Coleção demonstrativa',
            'label' => 'Lista demonstrativa de títulos',
            'posters' => $watchlist,
        ];
        require __DIR__ . '/../components/prototype/poster-section.php';
        ?>

        <section class="prototype-section" id="lancamentos" aria-labelledby="lancamentos-heading">
            <?php
            $headingId = 'lancamentos-heading';
            $heading = 'Próximos lançamentos';
            $description = 'Referência fictícia: ' . $referenceDateLabel;
            require __DIR__ . '/../components/prototype/section-header.php';
            ?>
            <div class="prototype-release-list" aria-label="Lançamentos pessoais em ordem cronológica">
                <?php foreach ($releases as $release): ?>
                    <?php require __DIR__ . '/../components/prototype/release-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <?php
        $posterSection = [
            'id' => 'recentes',
            'heading' => 'Disponíveis recentemente',
            'description' => 'Na sua coleção e ainda não assistidos',
            'label' => 'Títulos disponibilizados recentemente',
            'posters' => $recent,
        ];
        require __DIR__ . '/../components/prototype/poster-section.php';
        ?>
    <?php endif; ?>

    <?php
    $posterSection = [
        'id' => 'em-alta',
        'heading' => 'Em alta',
        'description' => 'Popularidade demonstrativa',
        'label' => 'Seleção demonstrativa de conteúdos populares',
        'posters' => $trending,
    ];
    require __DIR__ . '/../components/prototype/poster-section.php';

    $posterSection = [
        'id' => 'explorar',
        'heading' => 'Explorar',
        'description' => 'Seleção editorial fictícia',
        'label' => 'Descobertas demonstrativas',
        'posters' => $explore,
    ];
    require __DIR__ . '/../components/prototype/poster-section.php';
    ?>

    <footer class="prototype-demo-footer">
        <form class="prototype-scenario-control" method="get" action="/prototipo">
            <label for="prototype-scenario">Controle de demonstração</label>
            <div>
                <select id="prototype-scenario" name="cenario">
                    <?php foreach ($scenarioLabels as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $scenario === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Aplicar</button>
            </div>
        </form>
        <p class="prototype-demo-footnote">Dados fictícios em memória · referência temporal <time datetime="<?= e($referenceDate) ?>"><?= e($referenceDateLabel) ?></time> · sem persistência.</p>
    </footer>
    <div class="prototype-feedback" role="status" aria-live="polite" aria-atomic="true" data-prototype-feedback></div>
</div>
