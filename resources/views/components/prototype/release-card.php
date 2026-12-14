<?php

declare(strict_types=1);

/** @var array{title:string,type:string,detail:string,dateIso:string,dateLabel:string,image:?string} $release */
$initial = mb_strtoupper(mb_substr($release['title'], 0, 1));
?>
<article class="prototype-release-card">
    <div class="prototype-release-card__art<?= $release['image'] === null ? ' is-missing' : '' ?>" data-image-frame<?php if ($release['image'] === null): ?> role="img" aria-label="Imagem indisponível de <?= e($release['title']) ?>"<?php endif; ?>>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <?php if ($release['image'] !== null): ?>
            <img src="<?= e($release['image']) ?>" alt="Ilustração demonstrativa de <?= e($release['title']) ?>" loading="lazy" decoding="async" width="240" height="360" data-prototype-image>
        <?php endif; ?>
    </div>
    <div class="prototype-release-card__copy">
        <p><?= e($release['type']) ?> <span aria-hidden="true">·</span> <?= e($release['detail']) ?></p>
        <h3><?= e($release['title']) ?></h3>
        <time datetime="<?= e($release['dateIso']) ?>"><?= e($release['dateLabel']) ?></time>
    </div>
</article>
