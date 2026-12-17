<?php

declare(strict_types=1);

/** @var string $referenceDateLabel */
/** @var array<string,mixed> $releasesPage */
?>
<p class="prototype-release-context"><strong>Agenda pessoal</strong><span>Referência demonstrativa: <?= e($referenceDateLabel) ?></span></p>

<?php ob_start(); ?>
<nav class="prototype-filter-tabs" aria-label="Filtrar lançamentos por tipo">
    <?php foreach ($releasesPage['types'] as $value => $label): ?>
        <a href="<?= e($releasesPage['typeLinks'][$value]) ?>" class="<?= $releasesPage['type'] === $value ? 'is-active' : '' ?>"<?= $releasesPage['type'] === $value ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>
<?php
$filterPanelContent = (string) ob_get_clean();
$filterPanel = [
    'id' => 'release-filters',
    'label' => 'Filtros',
    'summary' => $releasesPage['types'][$releasesPage['type']],
    'icon' => 'filter',
    'activeCount' => $releasesPage['type'] === 'todos' ? 0 : 1,
];
require __DIR__ . '/../../components/prototype/filter-panel.php';
?>

<?php if ($releasesPage['groups'] === []): ?>
    <?php if (!$releasesPage['hasPersonalEvents']): ?>
        <section class="prototype-empty-state" aria-labelledby="releases-empty-heading"><div><p>Agenda vazia</p><h2 id="releases-empty-heading">Sua coleção não tem lançamentos pessoais pertinentes.</h2></div><a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a></section>
    <?php else: ?>
        <section class="prototype-empty-state" aria-labelledby="releases-filter-empty-heading"><div><p>Filtro sem correspondência</p><h2 id="releases-filter-empty-heading">Nenhum lançamento encontrado para <?= e($releasesPage['types'][$releasesPage['type']]) ?>.</h2></div><a href="<?= e($releasesPage['clearTypeUrl']) ?>">Limpar filtro</a></section>
    <?php endif; ?>
<?php else: ?>
    <?php foreach ($releasesPage['groups'] as $group): ?>
        <section class="prototype-section" aria-labelledby="release-group-<?= e($group['key']) ?>">
            <?php $headingId = 'release-group-' . $group['key']; $heading = $group['title']; $description = count($group['items']) . (count($group['items']) === 1 ? ' item' : ' itens'); require __DIR__ . '/../../components/prototype/section-header.php'; ?>
            <div class="prototype-release-list" aria-label="<?= e($group['title']) ?>">
                <?php foreach ($group['items'] as $release): ?><?php require __DIR__ . '/../../components/prototype/release-card.php'; ?><?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
