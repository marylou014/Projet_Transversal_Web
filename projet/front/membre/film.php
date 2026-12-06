<?php
// Pop-up détails d'un film. Inclus dans la boucle de recherche.php

$stat       = $stats[$film['id']] ?? ['moyenne' => 0, 'nb' => 0];
$avisDuFilm = $avisFilms[$film['id']] ?? [];
?>

<dialog id="popup-film-<?= (int) $film['id'] ?>">
    <h2 class="titre"><?= htmlspecialchars($film['title']) ?></h2>

    <div class="film-resume">
        <?php if (!empty($film['poster_path'])): ?>
            <img src="https://image.tmdb.org/t/p/w342<?= htmlspecialchars($film['poster_path']) ?>"
                 alt="Affiche de <?= htmlspecialchars($film['title']) ?>">
        <?php endif; ?>
        <div>
            <p><?= htmlspecialchars(implode(' · ', array_filter([$real, substr($film['release_date'] ?? '', 0, 4), $temps]))) ?></p>
            <p><?= htmlspecialchars($genres) ?></p>
            <p><?= htmlspecialchars($film['overview'] ?? '') ?></p>
        </div>
    </div>

    <h3>Note moyenne</h3>
    <?php if ($stat['nb'] === 0): ?>
        <p>Aucun avis pour le moment.</p>
    <?php else: ?>
        <?php $pleines = (int) round($stat['moyenne']); ?>
        <p class="etoiles"><?= str_repeat('★', $pleines) . str_repeat('☆', 5 - $pleines) ?></p>
        <p><?= $stat['moyenne'] ?> / 5 (<?= $stat['nb'] ?> avis)</p>
    <?php endif; ?>

    <h3>Derniers avis</h3>
    <?php foreach ($avisDuFilm as $avis): ?>
        <article class="avis-item">
            <p class="avis-entete">
                <?= htmlspecialchars($avis['nomUser']) ?> ·
                <?= str_repeat('★', (int) $avis['note']) ?>
                <?= $avis['coupCoeur'] ? '❤️' : '' ?>
            </p>
            <p><?= nl2br(htmlspecialchars($avis['Commentaire'])) ?></p>
        </article>
    <?php endforeach; ?>

    <button type="button" data-fermer>Fermer</button>
</dialog>
