<?php

declare(strict_types=1);

/** @var string $navigationVariant */
/** @var list<array{key:string,label:string,icon:string,href:string,active:bool,current?:bool}> $navigationItems */
$itemClass = $navigationVariant === 'bottom' ? 'prototype-bottom-nav__item' : 'prototype-nav__item';
?>
<?php foreach ($navigationItems as $item): ?>
    <a class="<?= e($itemClass) ?><?= $item['active'] ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= ($item['current'] ?? $item['active']) ? ' aria-current="page"' : '' ?> data-prototype-navigation-key="<?= e($item['key']) ?>">
        <svg aria-hidden="true"><use href="#prototype-icon-<?= e($item['icon']) ?>"/></svg>
        <span><?= e($item['label']) ?></span>
    </a>
<?php endforeach; ?>
