<?php

declare(strict_types=1);

/** @var string $headingId */
/** @var string $heading */
/** @var string $description */
?>
<header class="prototype-section-heading">
    <div>
        <h2 id="<?= e($headingId) ?>"><?= e($heading) ?></h2>
    </div>
    <span><?= e($description) ?></span>
</header>
