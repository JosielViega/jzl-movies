<?php

declare(strict_types=1);

/** @var array{title:string,type:string,year:string,image:string} $poster */
$initial = mb_strtoupper(mb_substr($poster['title'], 0, 1));
?>
<article class="prototype-poster-card">
    <div class="prototype-poster-card__art" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e($initial) ?></span>
        <img src="<?= e($poster['image']) ?>" alt="Ilustração demonstrativa de <?= e($poster['title']) ?>" loading="lazy" decoding="async" width="480" height="720" data-prototype-image>
        <span class="prototype-poster-card__type"><?= e($poster['type']) ?></span>
    </div>
    <div class="prototype-poster-card__copy">
        <h3><?= e($poster['title']) ?></h3>
        <p><?= e($poster['year']) ?> <span aria-hidden="true">·</span> Fictício</p>
    </div>
</article>
