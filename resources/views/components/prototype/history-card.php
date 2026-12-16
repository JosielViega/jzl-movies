<?php

declare(strict_types=1);

/** @var array<string, mixed> $historyItem */
$historyInitial = mb_strtoupper(mb_substr($historyItem['title'], 0, 1));
?>
<article class="prototype-history-card">
    <a class="prototype-history-card__art<?= $historyItem['image'] === null ? ' is-missing' : ' has-image' ?>" href="<?= e($historyItem['href']) ?>" aria-label="Ver detalhes de <?= e($historyItem['title']) ?>" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($historyInitial) ?></span>
        <?php if ($historyItem['image'] !== null): ?>
            <img src="<?= e($historyItem['image']) ?>" alt="Ilustração demonstrativa de <?= e($historyItem['title']) ?>" width="480" height="720" loading="lazy" decoding="async" data-prototype-image>
        <?php endif; ?>
    </a>
    <div class="prototype-history-card__copy">
        <p><?= e($historyItem['entryType'] === 'movie' ? 'Filme' : $historyItem['type'] . ' · Episódio') ?></p>
        <h3><a href="<?= e($historyItem['href']) ?>"><?= e($historyItem['title']) ?></a></h3>
        <?php if ($historyItem['entryType'] === 'episode'): ?>
            <span>T<?= e((string) $historyItem['seasonNumber']) ?> · E<?= e((string) $historyItem['episodeNumber']) ?> — <?= e($historyItem['episodeTitle']) ?></span>
        <?php else: ?>
            <span><?= e($historyItem['year']) ?> · Fictício</span>
        <?php endif; ?>
        <small><?= e($historyItem['durationLabel']) ?></small>
    </div>
</article>
