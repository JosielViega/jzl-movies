<?php

declare(strict_types=1);

/** @var array{id:string,title:string,episode:string,next:string,progress:int,nextProgress:int,image:string} $episode */
?>
<article class="prototype-episode-card" data-episode-card data-initial-progress="<?= e((string) $episode['progress']) ?>" data-next-progress="<?= e((string) $episode['nextProgress']) ?>">
    <div class="prototype-episode-card__image" data-image-frame>
        <span class="prototype-image-fallback" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($episode['title'], 0, 1))) ?></span>
        <img src="<?= e($episode['image']) ?>" alt="Cena ilustrada de <?= e($episode['title']) ?>" loading="lazy" decoding="async" width="960" height="540" data-prototype-image>
        <span class="prototype-episode-card__badge">Continuar</span>
    </div>
    <div class="prototype-episode-card__body">
        <div class="prototype-episode-card__copy">
            <p><?= e($episode['episode']) ?></p>
            <h3><?= e($episode['title']) ?></h3>
            <span>Próximo: <?= e($episode['next']) ?></span>
        </div>
        <div class="prototype-progress" aria-label="Progresso demonstrativo: <?= e((string) $episode['progress']) ?> por cento">
            <span class="prototype-progress__track"><span data-progress-bar style="--prototype-progress: <?= e((string) $episode['progress']) ?>%"></span></span>
            <strong data-progress-label><?= e((string) $episode['progress']) ?>%</strong>
        </div>
        <button class="prototype-watch-action" type="button" data-watch-toggle aria-pressed="false">
            <svg aria-hidden="true"><use href="#prototype-icon-check"/></svg>
            <span data-action-label>Marcar episódio assistido</span>
        </button>
    </div>
</article>
