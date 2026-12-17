<?php

declare(strict_types=1);

/** @var string $scenario */
/** @var array<string,string> $pageLinks */
/** @var array<string,mixed> $library */
$category = $library['category'];
$type = $library['type'];
$order = $library['order'];
$activeFilterCount = ($type !== 'todos' ? 1 : 0) + ($order !== 'atividade' ? 1 : 0);
?>
<section class="prototype-library" aria-label="Biblioteca pessoal demonstrativa">
    <nav class="prototype-library-tabs" aria-label="Categorias da Minha Lista">
        <?php foreach ($library['categories'] as $value => $label): ?>
            <a href="<?= e($library['categoryLinks'][$value]) ?>"<?= $category === $value ? ' aria-current="page"' : '' ?>>
                <span><?= e($label) ?></span>
                <?php $categoryCount = $library['counts'][$value]; ?>
                <strong aria-label="<?= e((string) $categoryCount) ?> <?= $categoryCount === 1 ? 'conteúdo' : 'conteúdos' ?>"><?= e((string) $categoryCount) ?></strong>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php ob_start(); ?>
    <div class="prototype-library-controls">
        <nav class="prototype-library-types" aria-label="Filtrar Minha Lista por tipo">
            <?php foreach ($library['types'] as $value => $label): ?>
                <a href="<?= e($library['typeLinks'][$value]) ?>"<?= $type === $value ? ' aria-current="true"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <form class="prototype-library-order" method="get" action="/prototipo/minha-lista">
            <input type="hidden" name="cenario" value="<?= e($scenario) ?>">
            <input type="hidden" name="categoria" value="<?= e($category) ?>">
            <input type="hidden" name="tipo" value="<?= e($type) ?>">
            <label for="library-order">Ordenar por</label>
            <div>
                <select id="library-order" name="ordem">
                    <?php foreach ($library['orders'] as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $order === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Aplicar</button>
            </div>
        </form>
    </div>
    <?php
    $filterPanelContent = (string) ob_get_clean();
    $filterPanel = [
        'id' => 'library-filters',
        'label' => 'Filtros',
        'summary' => $library['types'][$type] . ' · ' . $library['orders'][$order],
        'icon' => 'filter',
        'activeCount' => $activeFilterCount,
    ];
    require __DIR__ . '/../../components/prototype/filter-panel.php';
    ?>

    <?php if ($library['collectionCount'] === 0): ?>
        <section class="prototype-empty-state" aria-labelledby="library-empty-heading">
            <div>
                <p>Primeira descoberta</p>
                <h2 id="library-empty-heading">Sua coleção ainda está vazia.</h2>
            </div>
            <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
        </section>
    <?php elseif ($library['categoryCount'] === 0): ?>
        <section class="prototype-empty-state prototype-empty-state--compact" aria-labelledby="library-category-empty-heading">
            <div>
                <p>Categoria vazia</p>
                <h2 id="library-category-empty-heading">Nenhum conteúdo em <?= e(mb_strtolower($library['categories'][$category])) ?>.</h2>
            </div>
            <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
        </section>
    <?php elseif ($library['items'] === []): ?>
        <section class="prototype-empty-state prototype-empty-state--compact" aria-labelledby="library-filter-empty-heading">
            <div>
                <p>Filtro sem resultados</p>
                <h2 id="library-filter-empty-heading">Nenhum conteúdo desta categoria corresponde ao tipo escolhido.</h2>
            </div>
            <a href="<?= e($library['clearTypeUrl']) ?>">Limpar filtro de tipo</a>
        </section>
    <?php else: ?>
        <div class="prototype-library-grid" aria-label="Conteúdos em <?= e($library['categories'][$category]) ?>">
            <?php foreach ($library['items'] as $poster): ?>
                <?php require __DIR__ . '/../../components/prototype/poster-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
