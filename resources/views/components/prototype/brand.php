<?php

declare(strict_types=1);

/** @var bool $brandMobile */
/** @var array<string,string> $pageLinks */
?>
<a class="prototype-brand<?= $brandMobile ? ' prototype-brand--mobile' : '' ?>" href="<?= e($pageLinks['home']) ?>" aria-label="JZL Movies — ir para Início" data-prototype-brand>
    <span class="prototype-brand__mark" aria-hidden="true">J</span>
    <span><strong>JZL</strong><small>Movies</small></span>
</a>
