<?php

declare(strict_types=1);

/** @var string $scenario */
/** @var array<string,mixed> $discovery */
?>
<section class="prototype-discovery" aria-labelledby="explore-heading">
    <header class="prototype-discovery__header">
        <p>Descoberta no catálogo</p>
        <h2 id="explore-heading">Encontre sua próxima história.</h2>
    </header>
    <form class="prototype-discovery-form" method="get" action="/prototipo/explorar" role="search">
        <input type="hidden" name="cenario" value="<?= e($scenario) ?>">
        <label class="prototype-discovery-form__search" for="prototype-catalog-search">
            <span>Buscar por título</span>
            <input id="prototype-catalog-search" name="q" type="search" value="<?= e($discovery['query']) ?>" placeholder="Ex.: Maré de Vidro" minlength="2" maxlength="120" autocomplete="off">
        </label>
        <div class="prototype-discovery-form__filters">
            <label>Tipo<select name="tipo"><?php foreach ($discovery['types'] as $value => $label): ?><option value="<?= e($value) ?>"<?= $discovery['type'] === $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
            <label>Gênero<select name="genero"><?php foreach ($discovery['genres'] as $value => $label): ?><option value="<?= e($value) ?>"<?= $discovery['genre'] === $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
            <label>Ano<select name="ano"><option value="todos">Todos os anos</option><?php foreach ($discovery['years'] as $value): ?><option value="<?= e($value) ?>"<?= $discovery['year'] === $value ? ' selected' : '' ?>><?= e($value) ?></option><?php endforeach; ?></select></label>
            <label>Ordem<select name="ordem"><?php foreach ($discovery['orders'] as $value => $label): ?><option value="<?= e($value) ?>"<?= $discovery['order'] === $value ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
        </div>
        <div class="prototype-discovery-form__actions">
            <button type="submit">Aplicar busca e filtros</button>
            <a href="<?= e($discovery['clearUrl']) ?>">Limpar</a>
        </div>
    </form>
</section>

<?php if ($discovery['queryError'] !== null): ?>
    <section class="prototype-empty-state" role="alert"><div><p>Busca inválida</p><h2><?= e($discovery['queryError']) ?></h2></div><a href="<?= e($discovery['clearUrl']) ?>">Limpar busca</a></section>
<?php elseif ($discovery['isDiscovery']): ?>
    <?php foreach ($discovery['sections'] as $section): ?>
        <?php $posterSection = ['id' => 'descoberta-' . $section['key'], 'heading' => $section['title'], 'description' => 'Seleção fictícia do catálogo', 'label' => $section['title'], 'posters' => $section['items']]; require __DIR__ . '/../../components/prototype/poster-section.php'; ?>
    <?php endforeach; ?>
<?php else: ?>
    <section class="prototype-section" aria-labelledby="discovery-results-heading">
        <header class="prototype-section-header"><div><p>Catálogo filtrado</p><h2 id="discovery-results-heading"><?= e((string) $discovery['total']) ?> <?= $discovery['total'] === 1 ? 'resultado' : 'resultados' ?></h2></div></header>
        <?php if ($discovery['results'] === []): ?>
            <div class="prototype-empty-state"><div><p>Nenhum título encontrado</p><h2>Tente outros termos ou remova algum filtro.</h2></div><a href="<?= e($discovery['clearUrl']) ?>">Limpar filtros</a></div>
        <?php else: ?>
            <div class="prototype-poster-grid" aria-label="Resultados da busca">
                <?php foreach ($discovery['results'] as $poster): ?><?php require __DIR__ . '/../../components/prototype/poster-card.php'; ?><?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
