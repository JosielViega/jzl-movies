<?php

declare(strict_types=1);

/** @var string $scenario */
/** @var string $referenceDateLabel */
/** @var array<string,string> $pageLinks */
/** @var array<int,array<string,?string>> $releases */
/** @var array<int,array<string,?string>> $recent */
?>
<?php if ($scenario === 'novo'): ?>
    <section class="prototype-empty-state" aria-labelledby="lancamentos-vazios-heading">
        <div>
            <p>Agenda demonstrativa</p>
            <h2 id="lancamentos-vazios-heading">Nenhum lançamento pessoal neste cenário.</h2>
        </div>
        <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
    </section>
<?php else: ?>
    <?php if ($releases !== []): ?>
        <section class="prototype-section" aria-labelledby="proximos-lancamentos-heading">
            <?php
            $headingId = 'proximos-lancamentos-heading';
            $heading = 'Próximos lançamentos';
            $description = 'Referência fictícia: ' . $referenceDateLabel;
            require __DIR__ . '/../../components/prototype/section-header.php';
            ?>
            <div class="prototype-release-list" aria-label="Lançamentos pessoais em ordem cronológica">
                <?php foreach ($releases as $release): ?>
                    <?php require __DIR__ . '/../../components/prototype/release-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php
    $posterSection = [
        'id' => 'recentes',
        'heading' => 'Disponíveis recentemente',
        'description' => 'Na sua coleção e ainda não assistidos',
        'label' => 'Títulos disponibilizados recentemente',
        'posters' => $recent,
    ];
    require __DIR__ . '/../../components/prototype/poster-section.php';
    ?>

    <?php if ($recent === []): ?>
        <section class="prototype-status-card" aria-labelledby="sem-recentes-heading">
            <span aria-hidden="true">✓</span>
            <div>
                <h2 id="sem-recentes-heading">Sem pendências recentes</h2>
                <p>Este cenário não possui episódios recém-disponibilizados aguardando acompanhamento.</p>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
