<?php

declare(strict_types=1);

/** @var string $pageHeading */
?>
<header class="prototype-topbar" data-prototype-header>
    <?php $brandMobile = true; require __DIR__ . '/brand.php'; ?>
    <div class="prototype-topbar__meta">
        <span class="prototype-status-dot" aria-hidden="true"></span>
        <?php if ($contentOwnsHeading ?? false): ?>
            <p><?= e($pageHeading) ?></p>
        <?php else: ?>
            <h1><?= e($pageHeading) ?></h1>
        <?php endif; ?>
    </div>
</header>
