<?php

declare(strict_types=1);

/** @var array{id:string,title:string,type:string,year:string,image:?string,href:string,context?:string,contextDate?:string} $poster */
$initial = mb_strtoupper(mb_substr($poster['title'], 0, 1));
?>
<article class="prototype-poster-card">
    <a class="prototype-poster-card__art<?= $poster['image'] === null ? ' is-missing' : '' ?>" href="<?= e($poster['href']) ?>" aria-label="Ver detalhes de <?= e($poster['title']) ?>" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <?php if ($poster['image'] !== null): ?>
            <img src="<?= e($poster['image']) ?>" alt="Ilustração demonstrativa de <?= e($poster['title']) ?>" loading="lazy" decoding="async" width="480" height="720" data-prototype-image>
        <?php endif; ?>
        <span class="prototype-poster-card__type"><?= e($poster['type']) ?></span>
    </a>
    <div class="prototype-poster-card__copy">
        <h3><a href="<?= e($poster['href']) ?>"><?= e($poster['title']) ?></a></h3>
        <p><?= e($poster['year']) ?> <span aria-hidden="true">·</span> Fictício</p>
        <?php if (isset($poster['context'], $poster['contextDate'])): ?>
            <time datetime="<?= e($poster['contextDate']) ?>"><?= e($poster['context']) ?></time>
        <?php endif; ?>
    </div>
</article>
