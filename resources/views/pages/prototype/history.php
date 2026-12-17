<?php

declare(strict_types=1);

/** @var array<string, mixed> $history */
/** @var string $profileUrl */
?>
<div class="prototype-history-intro">
    <a class="prototype-history-back" href="<?= e($profileUrl) ?>">← Voltar ao Perfil</a>
    <p>Registros agrupados pela data assistida.</p>
</div>

<?php ob_start(); ?>
<nav class="prototype-filter-tabs" aria-label="Filtrar histórico por tipo">
    <?php foreach ($history['types'] as $value => $label): ?>
        <a href="<?= e($history['typeLinks'][$value]) ?>" class="<?= $history['type'] === $value ? 'is-active' : '' ?>"<?= $history['type'] === $value ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<?php
$filterPanelContent = (string) ob_get_clean();
$filterPanel = [
    'id' => 'history-filters',
    'label' => 'Filtros',
    'summary' => $history['types'][$history['type']],
    'icon' => 'filter',
    'activeCount' => $history['type'] === 'todos' ? 0 : 1,
];
require __DIR__ . '/../../components/prototype/filter-panel.php';
?>

<?php if ($history['groups'] === []): ?>
    <?php if (!$history['hasHistory']): ?>
        <section class="prototype-empty-state" aria-labelledby="history-empty-heading">
            <div><p>Histórico vazio</p><h2 id="history-empty-heading">Ainda não há registros assistidos neste cenário.</h2></div>
            <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
        </section>
    <?php else: ?>
        <section class="prototype-empty-state" aria-labelledby="history-filter-empty-heading">
            <div><p>Filtro sem correspondência</p><h2 id="history-filter-empty-heading">Nenhum registro encontrado para <?= e($history['types'][$history['type']]) ?>.</h2></div>
            <a href="<?= e($history['clearTypeUrl']) ?>">Limpar filtro</a>
        </section>
    <?php endif; ?>
<?php else: ?>
    <div class="prototype-history-timeline">
        <?php foreach ($history['groups'] as $group): ?>
            <section class="prototype-history-group" aria-labelledby="history-group-<?= e(str_replace([':', '-'], '', $group['key'])) ?>">
                <h2 id="history-group-<?= e(str_replace([':', '-'], '', $group['key'])) ?>"><?= e($group['title']) ?></h2>
                <div class="prototype-history-list">
                    <?php foreach ($group['items'] as $historyItem): ?><?php require __DIR__ . '/../../components/prototype/history-card.php'; ?><?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<p class="prototype-profile-scope">Datas e durações são metadados fictícios e determinísticos; não há edição, exclusão ou persistência.</p>
