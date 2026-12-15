<?php

declare(strict_types=1);

/** @var array<string,mixed> $episode */
/** @var bool $isNext */
/** @var int $seasonNumber */
$state = $episode['watched'] ? 'watched' : ($isNext ? 'next' : $episode['availability']);
$stateLabel = match ($state) {
    'watched' => 'Assistido',
    'next' => 'Próximo',
    'future' => 'Futuro',
    'unknown' => 'Exibição não confirmada',
    default => 'Disponível',
};
?>
<article class="media-episode-card is-<?= e($state) ?>" id="<?= e($episode['id']) ?>" data-detail-episode data-availability="<?= e($episode['availability']) ?>" data-watched="<?= $episode['watched'] ? 'true' : 'false' ?>" data-season-number="<?= e((string) $seasonNumber) ?>" data-episode-number="<?= e((string) $episode['number']) ?>">
    <div class="media-episode-card__image" data-image-frame aria-hidden="true">
        <span class="prototype-image-fallback">E<?= e((string) $episode['number']) ?></span>
    </div>
    <div class="media-episode-card__copy">
        <p>Episódio <?= e((string) $episode['number']) ?> <span aria-hidden="true">·</span> <span data-episode-state><?= e($stateLabel) ?></span></p>
        <h3><?= e($episode['title']) ?></h3>
        <p class="media-episode-card__meta">
            <?php if ($episode['dateIso'] !== null): ?><time datetime="<?= e($episode['dateIso']) ?>"><?= e($episode['dateLabel']) ?></time><?php else: ?><span><?= e($episode['dateLabel']) ?></span><?php endif; ?>
            <span><?= e($episode['duration']) ?></span>
        </p>
    </div>
    <div class="media-episode-card__action">
        <?php if (in_array($episode['availability'], ['future', 'unknown'], true)): ?>
            <span><?= $episode['availability'] === 'future' ? 'Disponível após a exibição' : 'Exibição não confirmada' ?></span>
        <?php else: ?>
            <button type="button" data-detail-episode-toggle aria-pressed="<?= $episode['watched'] ? 'true' : 'false' ?>" disabled>
                <span data-episode-action-label><?= $episode['watched'] ? 'Desmarcar assistido' : 'Marcar assistido' ?></span>
            </button>
        <?php endif; ?>
    </div>
</article>
