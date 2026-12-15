<?php

declare(strict_types=1);

/** @var string $currentPath */
/** @var string $scenario */
/** @var array<string,string> $scenarioLabels */
/** @var string $referenceDate */
/** @var string $referenceDateLabel */
/** @var array<string,string> $footerQuery */
?>
<footer class="prototype-demo-footer">
    <form class="prototype-scenario-control" method="get" action="<?= e($currentPath) ?>">
        <?php foreach (($footerQuery ?? []) as $name => $value): ?>
            <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>">
        <?php endforeach; ?>
        <label for="prototype-scenario">Controle de demonstração</label>
        <div>
            <select id="prototype-scenario" name="cenario">
                <?php foreach ($scenarioLabels as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $scenario === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Aplicar</button>
        </div>
    </form>
    <p class="prototype-demo-footnote">Dados fictícios em memória · referência temporal <time datetime="<?= e($referenceDate) ?>"><?= e($referenceDateLabel) ?></time> · ações temporárias, sem persistência.</p>
</footer>
<div class="prototype-feedback" role="status" aria-live="polite" aria-atomic="true" data-prototype-feedback></div>
