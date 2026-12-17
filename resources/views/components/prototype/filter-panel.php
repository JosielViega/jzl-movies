<?php

declare(strict_types=1);

/** @var array{id:string,label:string,summary:string,icon:string,activeCount:int,open?:bool} $filterPanel */
/** @var string $filterPanelContent */
?>
<details class="prototype-filter-panel"<?= ($filterPanel['open'] ?? false) ? ' open' : '' ?>>
    <summary class="prototype-filter-panel__summary">
        <svg aria-hidden="true"><use href="#prototype-icon-<?= e($filterPanel['icon']) ?>"/></svg>
        <span class="prototype-filter-panel__copy">
            <strong><?= e($filterPanel['label']) ?></strong>
            <small><?= e($filterPanel['summary']) ?></small>
        </span>
        <?php if ($filterPanel['activeCount'] > 0): ?>
            <span class="prototype-filter-panel__count" aria-label="<?= e((string) $filterPanel['activeCount']) ?> <?= $filterPanel['activeCount'] === 1 ? 'controle ativo' : 'controles ativos' ?>"><?= e((string) $filterPanel['activeCount']) ?></span>
        <?php endif; ?>
        <svg class="prototype-filter-panel__chevron" aria-hidden="true"><use href="#prototype-icon-chevron"/></svg>
    </summary>
    <div class="prototype-filter-panel__content" id="<?= e($filterPanel['id']) ?>">
        <?= $filterPanelContent ?>
    </div>
</details>
