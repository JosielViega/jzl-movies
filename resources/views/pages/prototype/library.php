<?php

declare(strict_types=1);

/** @var string $scenario */
/** @var array<string,string> $pageLinks */
/** @var array<int,array{id:string,title:string,episode:string,next:string,progress:int,nextProgress:int,image:string}> $watching */
/** @var array<int,array<string,?string>> $watchlist */
$isNewUser = $scenario === 'novo';
$isUpToDate = $scenario === 'em-dia';
?>
<?php if ($isNewUser): ?>
    <section class="prototype-empty-state" aria-labelledby="lista-vazia-heading">
        <div>
            <p>Minha Lista demonstrativa</p>
            <h2 id="lista-vazia-heading">Sua coleção ainda está vazia.</h2>
        </div>
        <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
    </section>
<?php elseif ($isUpToDate): ?>
    <section class="prototype-status-card" aria-labelledby="lista-em-dia-heading">
        <span aria-hidden="true">✓</span>
        <div>
            <h2 id="lista-em-dia-heading">Episódios em dia</h2>
            <p>A coleção demonstrativa continua disponível abaixo.</p>
        </div>
    </section>
<?php elseif ($watching !== []): ?>
    <section class="prototype-section prototype-section--episodes" aria-labelledby="lista-episodios-heading">
        <?php
        $headingId = 'lista-episodios-heading';
        $heading = 'Próximos episódios';
        $description = count($watching) . ' séries em andamento';
        require __DIR__ . '/../../components/prototype/section-header.php';
        ?>
        <div class="prototype-episode-list" aria-label="Próximos episódios da Minha Lista">
            <?php foreach ($watching as $episode): ?>
                <?php require __DIR__ . '/../../components/prototype/episode-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php
$posterSection = [
    'id' => 'quero-assistir',
    'heading' => 'Quero assistir',
    'description' => 'Coleção demonstrativa',
    'label' => 'Lista demonstrativa de títulos',
    'posters' => $watchlist,
];
require __DIR__ . '/../../components/prototype/poster-section.php';
?>
