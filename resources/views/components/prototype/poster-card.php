<?php

declare(strict_types=1);

/** @var array{title:string,type:string,year:string,image:?string,context?:string,contextDate?:string} $poster */
$initial = mb_strtoupper(mb_substr($poster['title'], 0, 1));
?>
<article class="prototype-poster-card">
    <div class="prototype-poster-card__art<?= $poster['image'] === null ? ' is-missing' : '' ?>" data-image-frame<?php if ($poster['image'] === null): ?> role="img" aria-label="Imagem indisponível de <?= e($poster['title']) ?>"<?php endif; ?>>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <?php if ($poster['image'] !== null): ?>
            <img src="<?= e($poster['image']) ?>" alt="Ilustração demonstrativa de <?= e($poster['title']) ?>" loading="lazy" decoding="async" width="480" height="720" data-prototype-image>
        <?php endif; ?>
        <span class="prototype-poster-card__type"><?= e($poster['type']) ?></span>
    </div>
    <div class="prototype-poster-card__copy">
        <h3><?= e($poster['title']) ?></h3>
        <p><?= e($poster['year']) ?> <span aria-hidden="true">·</span> Fictício</p>
        <?php if (isset($poster['context'], $poster['contextDate'])): ?>
            <time datetime="<?= e($poster['contextDate']) ?>"><?= e($poster['context']) ?></time>
        <?php endif; ?>
    </div>
</article>
