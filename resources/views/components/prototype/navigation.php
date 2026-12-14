<?php

declare(strict_types=1);

$items = [
    ['label' => 'Início', 'icon' => 'home', 'href' => '#inicio', 'active' => true],
    ['label' => 'Explorar', 'icon' => 'compass', 'href' => '#explorar'],
    [
        'label' => 'Minha Lista',
        'icon' => 'bookmark',
        'href' => '#quero-assistir',
        'disabled' => ($scenario ?? 'ativo') === 'novo',
        'disabledTitle' => 'Sem coleção pessoal neste cenário',
        'disabledLabel' => 'Vazia',
    ],
    [
        'label' => 'Lançamentos',
        'icon' => 'calendar',
        'href' => '#lancamentos',
        'disabled' => ($scenario ?? 'ativo') === 'novo',
        'disabledTitle' => 'Sem lançamentos pessoais neste cenário',
        'disabledLabel' => 'Sem itens',
    ],
    ['label' => 'Perfil', 'icon' => 'user', 'disabled' => true],
];
?>
<aside class="prototype-sidebar" aria-label="Navegação experimental">
    <a class="prototype-brand" href="#inicio" aria-label="JZL Movies — início do protótipo">
        <span class="prototype-brand__mark" aria-hidden="true">J</span>
        <span><strong>JZL</strong><small>Movies</small></span>
    </a>
    <nav class="prototype-nav">
        <?php foreach ($items as $item): ?>
            <?php if (($item['disabled'] ?? false) === true): ?>
                <span class="prototype-nav__item is-disabled" aria-disabled="true" title="<?= e($item['disabledTitle'] ?? 'Disponível em uma etapa futura') ?>">
                    <svg aria-hidden="true"><use href="#prototype-icon-<?= e($item['icon']) ?>"/></svg>
                    <span><?= e($item['label']) ?></span>
                    <small><?= e($item['disabledLabel'] ?? 'Em breve') ?></small>
                </span>
            <?php else: ?>
                <a class="prototype-nav__item<?= ($item['active'] ?? false) ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= ($item['active'] ?? false) ? ' aria-current="page"' : '' ?>>
                    <svg aria-hidden="true"><use href="#prototype-icon-<?= e($item['icon']) ?>"/></svg>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <p class="prototype-sidebar__note">Experimento visual<br><strong>Dados fictícios</strong></p>
</aside>

<nav class="prototype-bottom-nav" aria-label="Navegação experimental">
    <?php foreach ($items as $item): ?>
        <?php if (($item['disabled'] ?? false) === true): ?>
            <span class="prototype-bottom-nav__item is-disabled" aria-disabled="true">
                <svg aria-hidden="true"><use href="#prototype-icon-<?= e($item['icon']) ?>"/></svg>
                <span><?= e($item['label']) ?></span>
            </span>
        <?php else: ?>
            <a class="prototype-bottom-nav__item<?= ($item['active'] ?? false) ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= ($item['active'] ?? false) ? ' aria-current="page"' : '' ?>>
                <svg aria-hidden="true"><use href="#prototype-icon-<?= e($item['icon']) ?>"/></svg>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
