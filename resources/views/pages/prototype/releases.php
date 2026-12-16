<?php

declare(strict_types=1);

/** @var string $referenceDateLabel */
/** @var array<string,mixed> $releasesPage */
?>
<section class="prototype-page-intro" aria-labelledby="releases-heading">
    <p>Agenda pessoal fictícia</p>
    <h2 id="releases-heading">Lançamentos da sua coleção.</h2>
    <span>Organizados a partir de <?= e($referenceDateLabel) ?>, com datas conhecidas e pendências confirmadas.</span>
</section>

<nav class="prototype-filter-tabs" aria-label="Filtrar lançamentos por tipo">
    <?php foreach ($releasesPage['types'] as $value => $label): ?>
        <a href="<?= e($releasesPage['typeLinks'][$value]) ?>" class="<?= $releasesPage['type'] === $value ? 'is-active' : '' ?>"<?= $releasesPage['type'] === $value ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($releasesPage['groups'] === []): ?>
    <section class="prototype-empty-state" aria-labelledby="releases-empty-heading"><div><p>Agenda vazia</p><h2 id="releases-empty-heading">Nenhum lançamento pessoal neste recorte.</h2></div><a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a></section>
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
