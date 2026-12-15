<?php

declare(strict_types=1);

/** @var array<string,mixed> $media */
/** @var array<string,mixed> $libraryState */
/** @var array<string,string> $pageLinks */
$initial = mb_strtoupper(mb_substr($media['title'], 0, 1));
$isMovie = $media['type'] === 'Filme';
$progress = $media['progress'];
$nextEpisodeId = $progress['nextId'];
$categoryLabel = match ($libraryState['category']) {
    'quero-assistir' => 'Quero assistir',
    'assistindo' => 'Assistindo',
    'assistidos' => 'Assistidos',
    default => 'Fora da Minha Lista',
};
$categoryDetail = in_array($libraryState['category'], ['assistindo', 'assistidos'], true)
    ? $categoryLabel . ' · ' . $libraryState['statusLabel']
    : $categoryLabel;
?>
<article class="media-detail" data-media-detail data-media-type="<?= e(mb_strtolower($media['type'])) ?>" data-release-state="<?= e($media['releaseState']) ?>" data-in-collection="<?= $media['inCollection'] ? 'true' : 'false' ?>" data-movie-watched="<?= $media['watched'] ? 'true' : 'false' ?>" data-story-state="<?= e((string) $media['storyState']) ?>">
    <a class="media-detail__back" href="<?= e($pageLinks['explore']) ?>">← Voltar para Explorar</a>

    <header class="media-detail__hero">
        <div class="media-detail__backdrop<?= $media['backdrop'] === null ? ' is-missing' : ' has-image' ?>" data-image-frame>
            <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
            <?php if ($media['backdrop'] !== null): ?>
                <img src="<?= e($media['backdrop']) ?>" alt="" decoding="async" width="1440" height="810" data-prototype-image>
            <?php endif; ?>
        </div>
        <div class="media-detail__identity">
            <div class="media-detail__poster<?= $media['image'] === null ? ' is-missing' : ' has-image' ?>" data-image-frame role="img" aria-label="<?= $media['image'] === null ? 'Imagem indisponível de ' : 'Pôster ilustrado de ' ?><?= e($media['title']) ?>">
                <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
                <?php if ($media['image'] !== null): ?>
                    <img src="<?= e($media['image']) ?>" alt="" decoding="async" width="480" height="720" data-prototype-image>
                <?php endif; ?>
            </div>
            <div class="media-detail__intro">
                <p class="media-detail__eyebrow"><?= e($media['type']) ?> <span aria-hidden="true">·</span> <?= e($media['releaseLabel']) ?></p>
                <h1><?= e($media['title']) ?></h1>
                <p class="media-detail__meta">
                    <span><?= e($media['year']) ?></span>
                    <?php if ($media['duration'] !== null): ?><span><?= e($media['duration']) ?></span><?php endif; ?>
                    <span><?= e(implode(' · ', $media['genres'])) ?></span>
                </p>
                <div class="media-detail__actions" data-media-actions>
                    <button type="button" data-collection-toggle aria-pressed="<?= $media['inCollection'] ? 'true' : 'false' ?>" disabled>
                        <span data-collection-label><?= $media['inCollection'] ? 'Remover da Minha Lista' : 'Adicionar à Minha Lista' ?></span>
                    </button>
                    <?php if ($isMovie): ?>
                        <?php if ($media['releaseState'] === 'released'): ?>
                            <button type="button" data-movie-watch-toggle aria-pressed="<?= $media['watched'] ? 'true' : 'false' ?>" disabled>
                                <span data-movie-watch-label><?= $media['watched'] ? 'Desmarcar assistido' : 'Marcar como assistido' ?></span>
                            </button>
                        <?php else: ?>
                            <button type="button" disabled><?= $media['releaseState'] === 'future' ? 'Disponível após a estreia' : 'Exibição não confirmada' ?></button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <p class="media-detail__category">Categoria demonstrativa: <strong data-library-category-label><?= e($categoryDetail) ?></strong></p>
            </div>
        </div>
    </header>

    <?php if (!$isMovie): ?>
        <section class="media-seasons" aria-labelledby="media-seasons-heading" data-media-seasons data-initial-season="<?= e((string) $progress['initialSeason']) ?>">
            <div class="media-seasons__heading">
                <div>
                    <p>Acompanhamento local</p>
                    <h2 id="media-seasons-heading">Temporadas e episódios</h2>
                </div>
                <div class="media-season-progress" role="progressbar" aria-label="Progresso dos episódios disponíveis" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= e((string) $progress['percent']) ?>" data-season-progress>
                    <span><i style="--media-progress: <?= e((string) $progress['percent']) ?>%" data-season-progress-bar></i></span>
                    <strong data-season-progress-label><?= e((string) $progress['watched']) ?>/<?= e((string) $progress['eligible']) ?> assistidos</strong>
                </div>
            </div>
            <p class="media-seasons__next" data-next-episode><?= $nextEpisodeId === null ? 'Nenhum episódio disponível pendente.' : sprintf('Próximo: Temporada %d · Episódio %d — %s.', $progress['nextSeason'], $progress['nextEpisode'], e((string) $progress['nextTitle'])) ?></p>
            <div class="media-season-tabs" role="tablist" aria-label="Selecionar temporada">
                <?php foreach ($media['seasons'] as $season): ?>
                    <button id="season-tab-<?= e((string) $season['number']) ?>" type="button" role="tab" aria-selected="<?= $season['number'] === $progress['initialSeason'] ? 'true' : 'false' ?>" aria-controls="season-panel-<?= e((string) $season['number']) ?>" data-season-select="<?= e((string) $season['number']) ?>" disabled><?= e($season['label']) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="media-season-panels">
                <?php foreach ($media['seasons'] as $season): ?>
                    <section class="media-season-panel" id="season-panel-<?= e((string) $season['number']) ?>" role="tabpanel" aria-labelledby="season-tab-<?= e((string) $season['number']) ?>" data-season-panel="<?= e((string) $season['number']) ?>">
                        <div class="media-season-panel__heading">
                            <h3><?= e($season['label']) ?></h3>
                            <?php $episodeCount = count($season['episodes']); ?>
                            <p><?= e((string) $episodeCount) ?> <?= $episodeCount === 1 ? 'episódio' : 'episódios' ?><?= $season['note'] !== null ? ' · ' . e($season['note']) : '' ?></p>
                        </div>
                        <div class="media-episode-list">
                            <?php foreach ($season['episodes'] as $episode): ?>
                                <?php $isNext = $episode['id'] === $nextEpisodeId; $seasonNumber = $season['number']; require __DIR__ . '/../../components/prototype/media-episode-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="media-detail__synopsis" aria-labelledby="media-synopsis-heading">
        <p>Sinopse</p>
        <h2 id="media-synopsis-heading">Sobre <?= e($media['title']) ?></h2>
        <p><?= e($media['synopsis']) ?></p>
    </section>
</article>
