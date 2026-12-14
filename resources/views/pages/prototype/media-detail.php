<?php

declare(strict_types=1);

/** @var array<string,mixed> $media */
/** @var array<string,string> $pageLinks */
$initial = mb_strtoupper(mb_substr($media['title'], 0, 1));
$isMovie = $media['type'] === 'Filme';
$eligibleEpisodes = 0;
$watchedEpisodes = 0;
$nextEpisodeId = null;

foreach ($media['seasons'] as $season) {
    foreach ($season['episodes'] as $episode) {
        if ($episode['availability'] !== 'available') {
            continue;
        }
        $eligibleEpisodes++;
        if ($episode['watched']) {
            $watchedEpisodes++;
        } elseif ($nextEpisodeId === null) {
            $nextEpisodeId = $episode['id'];
        }
    }
}
$progress = $eligibleEpisodes > 0 ? (int) round($watchedEpisodes / $eligibleEpisodes * 100) : 0;
?>
<article class="media-detail" data-media-detail data-media-type="<?= e(mb_strtolower($media['type'])) ?>">
    <a class="media-detail__back" href="<?= e($pageLinks['explore']) ?>">← Voltar para Explorar</a>

    <header class="media-detail__hero">
        <div class="media-detail__backdrop<?= $media['backdrop'] === null ? ' is-missing' : '' ?>" data-image-frame>
            <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
            <?php if ($media['backdrop'] !== null): ?>
                <img src="<?= e($media['backdrop']) ?>" alt="" decoding="async" width="1440" height="810" data-prototype-image>
            <?php endif; ?>
        </div>
        <div class="media-detail__identity">
            <div class="media-detail__poster<?= $media['image'] === null ? ' is-missing' : '' ?>" data-image-frame role="img" aria-label="<?= $media['image'] === null ? 'Imagem indisponível de ' : 'Pôster ilustrado de ' ?><?= e($media['title']) ?>">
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
            </div>
        </div>
    </header>

    <section class="media-detail__synopsis" aria-labelledby="media-synopsis-heading">
        <p>Sinopse</p>
        <h2 id="media-synopsis-heading">Sobre <?= e($media['title']) ?></h2>
        <p><?= e($media['synopsis']) ?></p>
    </section>

    <?php if (!$isMovie): ?>
        <section class="media-seasons" aria-labelledby="media-seasons-heading" data-media-seasons>
            <div class="media-seasons__heading">
                <div>
                    <p>Acompanhamento local</p>
                    <h2 id="media-seasons-heading">Temporadas e episódios</h2>
                </div>
                <div class="media-season-progress" role="progressbar" aria-label="Progresso dos episódios disponíveis" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= e((string) $progress) ?>" data-season-progress>
                    <span><i style="--media-progress: <?= e((string) $progress) ?>%" data-season-progress-bar></i></span>
                    <strong data-season-progress-label><?= e((string) $watchedEpisodes) ?>/<?= e((string) $eligibleEpisodes) ?> assistidos</strong>
                </div>
            </div>
            <p class="media-seasons__next" data-next-episode><?= $nextEpisodeId === null ? 'Nenhum episódio disponível pendente.' : 'Próximo episódio disponível destacado abaixo.' ?></p>
            <div class="media-season-tabs" role="tablist" aria-label="Selecionar temporada">
                <?php foreach ($media['seasons'] as $index => $season): ?>
                    <button id="season-tab-<?= e((string) $season['number']) ?>" type="button" role="tab" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="season-panel-<?= e((string) $season['number']) ?>" data-season-select="<?= e((string) $season['number']) ?>" disabled><?= e($season['label']) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="media-season-panels">
                <?php foreach ($media['seasons'] as $index => $season): ?>
                    <section class="media-season-panel" id="season-panel-<?= e((string) $season['number']) ?>" role="tabpanel" aria-labelledby="season-tab-<?= e((string) $season['number']) ?>" data-season-panel="<?= e((string) $season['number']) ?>">
                        <div class="media-season-panel__heading">
                            <h3><?= e($season['label']) ?></h3>
                            <p><?= e((string) count($season['episodes'])) ?> episódios<?= $season['note'] !== null ? ' · ' . e($season['note']) : '' ?></p>
                        </div>
                        <div class="media-episode-list">
                            <?php foreach ($season['episodes'] as $episode): ?>
                                <?php $isNext = $episode['id'] === $nextEpisodeId; require __DIR__ . '/../../components/prototype/media-episode-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</article>
