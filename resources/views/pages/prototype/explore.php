<?php

declare(strict_types=1);

/** @var array<int,array<string,?string>> $trending */
/** @var array<int,array<string,?string>> $explore */
?>
<section class="prototype-page-intro" aria-labelledby="explore-intro-heading">
    <p>Descoberta demonstrativa</p>
    <h2 id="explore-intro-heading">Encontre a próxima história para acompanhar.</h2>
    <span>Seleções editoriais estáticas, sem busca ou recomendação real.</span>
</section>

<?php
$posterSection = [
    'id' => 'em-alta',
    'heading' => 'Em alta',
    'description' => 'Popularidade demonstrativa',
    'label' => 'Seleção demonstrativa de conteúdos populares',
    'posters' => $trending,
];
require __DIR__ . '/../../components/prototype/poster-section.php';

$posterSection = [
    'id' => 'explorar-titulos',
    'heading' => 'Explorar',
    'description' => 'Seleção editorial fictícia',
    'label' => 'Descobertas demonstrativas',
    'posters' => $explore,
];
require __DIR__ . '/../../components/prototype/poster-section.php';
?>
