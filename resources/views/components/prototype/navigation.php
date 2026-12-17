<?php

declare(strict_types=1);

/** @var list<array{label:string,icon:string,href:string,active:bool}> $navigationItems */
?>
<aside class="prototype-sidebar" aria-label="Navegação experimental" data-prototype-navigation="sidebar">
    <?php $brandMobile = false; require __DIR__ . '/brand.php'; ?>
    <nav class="prototype-nav">
        <?php $navigationVariant = 'sidebar'; require __DIR__ . '/navigation-items.php'; ?>
    </nav>
    <p class="prototype-sidebar__note">Experimento visual<br><strong>Dados fictícios</strong></p>
</aside>

<nav class="prototype-bottom-nav" aria-label="Navegação experimental" data-prototype-navigation="bottom">
    <?php $navigationVariant = 'bottom'; require __DIR__ . '/navigation-items.php'; ?>
</nav>
