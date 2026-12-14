<?php

declare(strict_types=1);

/** @var string $appName */
/** @var string $csrfField */
/** @var array $flashes */
?>
<section class="hero">
    <p class="eyebrow">Seu entretenimento em um só lugar</p>
    <h1><?= e($appName) ?></h1>
    <p>Uma base simples para descobrir, organizar e acompanhar filmes, séries e animes.</p>
</section>

<?php foreach ($flashes as $type => $messages): ?>
    <?php foreach ($messages as $message): ?>
        <p class="flash flash-<?= e($type) ?>" role="status"><?= e($message) ?></p>
    <?php endforeach; ?>
<?php endforeach; ?>

<section class="card">
    <h2>Exemplo de envio protegido</h2>
    <p>Este exemplo demonstra requisição, validação, CSRF, mensagem de retorno e redirecionamento HTTP. Nenhum dado de negócio é armazenado.</p>
    <form action="/example" method="post">
        <?= $csrfField ?>
        <label for="message">Mensagem curta</label>
        <input id="message" name="message" type="text" minlength="2" maxlength="120" required>
        <button type="submit">Enviar exemplo</button>
    </form>
</section>
