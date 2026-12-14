<?php

declare(strict_types=1);

/** @var array{id:string,heading:string,description:string,label:string,posters:array<int,array<string,?string>>} $posterSection */
?>
<?php if ($posterSection['posters'] !== []): ?>
<section class="prototype-section" id="<?= e($posterSection['id']) ?>" aria-labelledby="<?= e($posterSection['id']) ?>-heading">
    <?php
    $headingId = $posterSection['id'] . '-heading';
    $heading = $posterSection['heading'];
    $description = $posterSection['description'];
    require __DIR__ . '/section-header.php';
    ?>
    <div class="prototype-horizontal-track prototype-horizontal-track--posters" tabindex="0" aria-label="<?= e($posterSection['label']) ?>">
        <?php foreach ($posterSection['posters'] as $poster): ?>
            <?php require __DIR__ . '/poster-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
