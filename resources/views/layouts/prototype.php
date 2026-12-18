<?php

declare(strict_types=1);

/** @var string $content */
/** @var string $title */
/** @var string $pageHeading */
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0C0D10">
    <meta name="description" content="Experimento visual local e sem persistência do JZL Movies.">
    <title><?= e($title ?? 'JZL Movies') ?></title>
    <link rel="stylesheet" href="/assets/css/prototype.css?v=jzl09a1">
    <script src="/assets/js/prototype.js?v=jzl09a1" defer></script>
    <script src="/assets/js/prototype-navigation.js?v=jzl09b1" defer></script>
</head>
<body
    class="prototype-body"
    data-prototype-initial-heading="<?= e($pageHeading) ?>"
    data-prototype-initial-content-owns-heading="<?= ($contentOwnsHeading ?? false) ? 'true' : 'false' ?>"
    data-prototype-initial-scenario="<?= e($scenario ?? 'ativo') ?>"
>
    <a class="prototype-skip-link" href="#conteudo-prototipo">Ir para o conteúdo</a>
    <?php require __DIR__ . '/../components/prototype/icon-sprite.php'; ?>
    <div class="prototype-app">
        <?php require __DIR__ . '/../components/prototype/navigation.php'; ?>
        <main class="prototype-main" id="conteudo-prototipo" tabindex="-1">
            <div class="prototype-page">
                <?php require __DIR__ . '/../components/prototype/header.php'; ?>
                <div class="prototype-page__content" data-prototype-page-region>
                    <?php require __DIR__ . '/../components/prototype/page-region.php'; ?>
                </div>
            </div>
        </main>
    </div>
    <?php require __DIR__ . '/../components/prototype/feedback.php'; ?>
</body>
</html>
