<?php

declare(strict_types=1);

/** @var array<string,mixed> $release */
$initial = mb_strtoupper(mb_substr($release['title'], 0, 1));
?>
<article class="prototype-release-card">
    <a class="prototype-release-card__art<?= $release['image'] === null ? ' is-missing' : ' has-image' ?>" href="<?= e($release['href']) ?>" aria-label="Ver detalhes de <?= e($release['title']) ?>" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <?php if ($release['image'] !== null): ?>
            <img src="<?= e($release['image']) ?>" alt="Ilustração demonstrativa de <?= e($release['title']) ?>" loading="lazy" decoding="async" width="240" height="360" data-prototype-image>
        <?php endif; ?>
    </a>
    <div class="prototype-release-card__copy">
        <p><?= e($release['type']) ?> <span aria-hidden="true">·</span> <?= e($release['detail']) ?></p>
        <h3><a href="<?= e($release['href']) ?>"><?= e($release['title']) ?></a></h3>
        <?php if ($release['dateIso'] !== null && $release['dateLabel'] !== null): ?>
            <time datetime="<?= e($release['dateIso']) ?>"><?= e($release['dateLabel']) ?></time>
        <?php else: ?>
            <span class="prototype-release-card__status"><?= e($release['statusLabel'] ?? 'Data a confirmar') ?></span>
        <?php endif; ?>
    </div>
</article>
