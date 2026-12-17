<?php

declare(strict_types=1);

/** @var array{id:string,title:string,type:string,year:string,image:?string,href:string,context?:string,contextDate?:string} $poster */
$initial = mb_strtoupper(mb_substr($poster['title'], 0, 1));
$isLibraryCard = isset($poster['category'], $poster['statusLabel']);
$showLibraryState = $isLibraryCard
    && ($poster['category'] !== 'quero-assistir' || $poster['statusLabel'] !== 'Quero assistir');
?>
<article class="prototype-poster-card">
    <a class="prototype-poster-card__art<?= $poster['image'] === null ? ' is-missing' : ' has-image' ?>" href="<?= e($poster['href']) ?>" aria-label="Ver detalhes de <?= e($poster['title']) ?>" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <?php if ($poster['image'] !== null): ?>
            <img src="<?= e($poster['image']) ?>" alt="Ilustração demonstrativa de <?= e($poster['title']) ?>" loading="lazy" decoding="async" width="480" height="720" data-prototype-image>
        <?php endif; ?>
        <?php if ($showLibraryState): ?>
            <span class="prototype-poster-card__state<?= $poster['isUpToDate'] ? ' is-positive' : '' ?>"><?= e($poster['statusLabel']) ?></span>
        <?php endif; ?>
        <span class="prototype-poster-card__type"><?= e($poster['type']) ?></span>
    </a>
    <div class="prototype-poster-card__copy">
        <h3><a href="<?= e($poster['href']) ?>"><?= e($poster['title']) ?></a></h3>
        <p><?= e($poster['year']) ?></p>
        <?php if (isset($poster['context'], $poster['contextDate'])): ?>
            <time datetime="<?= e($poster['contextDate']) ?>"><?= e($poster['context']) ?></time>
        <?php endif; ?>
        <?php if ($isLibraryCard && $poster['category'] === 'assistindo'): ?>
            <div class="prototype-poster-card__progress" role="progressbar" aria-label="Progresso de <?= e($poster['title']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= e((string) $poster['progress']) ?>">
                <span><i style="--library-progress: <?= e((string) $poster['progress']) ?>%"></i></span>
                <small><?= e((string) $poster['watchedEpisodes']) ?>/<?= e((string) $poster['eligibleEpisodes']) ?> assistidos</small>
            </div>
        <?php endif; ?>
    </div>
</article>
