<?php

declare(strict_types=1);

/** @var array<string, mixed> $profile */
/** @var string $historyUrl */
$identity = $profile['identity'];
$statistics = $profile['statistics'];
?>
<article class="prototype-profile-hero" aria-labelledby="profile-identity-heading">
    <div class="prototype-profile-cover<?= $profile['coverImages'] !== [] ? ' has-posters' : '' ?>" aria-label="Capa demonstrativa do perfil">
        <?php if ($profile['coverImages'] !== []): ?>
            <div class="prototype-profile-cover__posters" aria-hidden="true">
                <?php foreach ($profile['coverImages'] as $image): ?>
                    <img src="<?= e($image) ?>" alt="" width="480" height="720" loading="eager" decoding="async">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="prototype-profile-identity">
        <span class="prototype-profile-avatar" aria-label="Avatar demonstrativo de <?= e($identity['name']) ?>"><?= e($identity['initials']) ?></span>
        <div class="prototype-profile-identity__copy">
            <p>Identidade demonstrativa</p>
            <h2 id="profile-identity-heading"><?= e($identity['name']) ?></h2>
            <span>@<?= e($identity['username']) ?></span>
        </div>
        <dl class="prototype-profile-social" aria-label="Indicadores sociais demonstrativos">
            <div><dt>Seguidores</dt><dd><?= e((string) $identity['followers']) ?></dd></div>
            <div><dt>Seguindo</dt><dd><?= e((string) $identity['following']) ?></dd></div>
        </dl>
    </div>
    <p class="prototype-profile-social-note">Indicadores sociais fictícios; nenhum relacionamento funcional é criado.</p>
</article>

<section class="prototype-profile-journey" aria-labelledby="profile-journey-heading">
    <div class="prototype-profile-time">
        <div><p>Tempo conhecido assistido</p><h2 id="profile-journey-heading"><?= e($statistics['knownTimeLabel']) ?></h2></div>
        <?php if ($statistics['isPartialTime']): ?><span>Parcial · <?= e((string) $statistics['unknownDurationRecords']) ?> sem duração</span><?php else: ?><span>Durações conhecidas</span><?php endif; ?>
    </div>
    <dl class="prototype-profile-stats">
        <div><dt>Filmes assistidos</dt><dd><?= e((string) $statistics['moviesWatched']) ?></dd></div>
        <div><dt>Séries concluídas</dt><dd><?= e((string) $statistics['seriesCompleted']) ?></dd></div>
        <div><dt>Animes concluídos</dt><dd><?= e((string) $statistics['animeCompleted']) ?></dd></div>
        <div><dt>Episódios assistidos</dt><dd><?= e((string) $statistics['episodesWatched']) ?></dd><small><?= e((string) $statistics['seriesEpisodesWatched']) ?> de séries · <?= e((string) $statistics['animeEpisodesWatched']) ?> de animes</small></div>
    </dl>
    <a class="prototype-profile-history-link" href="<?= e($historyUrl) ?>">Ver histórico completo</a>
</section>

<?php if ($profile['recent'] !== []): ?>
    <?php
    $posterSection = [
        'id' => 'assistidos-recentemente',
        'heading' => 'Assistidos recentemente',
        'description' => count($profile['recent']) . ' títulos distintos',
        'label' => 'Títulos assistidos recentemente',
        'posters' => $profile['recent'],
    ];
    require __DIR__ . '/../../components/prototype/poster-section.php';
    ?>
<?php else: ?>
    <section class="prototype-empty-state" aria-labelledby="profile-empty-heading">
        <div><p>Primeiro play</p><h2 id="profile-empty-heading">Ainda não há registros assistidos neste cenário.</h2></div>
        <a href="<?= e($pageLinks['explore']) ?>">Explorar títulos</a>
    </section>
<?php endif; ?>

<p class="prototype-profile-scope">Perfil e histórico refletem somente as marcações iniciais do cenário selecionado; ações locais não persistem entre páginas.</p>
