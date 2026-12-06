<?php
require_once __DIR__ . '/../../back/routes/bibliotheque.php';

$user  = page_connexion_requise();
$films = recupererBibliotheque((int) $user['id']);
$tagsParVue = recupererTags((int) $user['id']);
$tags = recupererToutTags((int) $user['id']);

include '../includes/header.php';
?>

    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="../asset/css/header.css">
    <link rel="stylesheet" href="../asset/css/footer.css">
    <link rel="stylesheet" href="../asset/css/bibliotheque.css">

    <main>
        <br><h1 class="LEtitre">Ma bibliothèque</h1><br>

        <?php if (empty($films)): ?>
            <p class="message">Ta bibliothèque est vide. <a href="recherche.php">Ajoute un film</a></p>
        <?php else: ?>
            <section class="liste-biblio">
                <?php foreach ($films as $film): ?>
                    <?php
                    $note  = (int) ($film['note'] ?? 0);
                    $duree = formaterDuree($film['temps'] !== null ? (int) $film['temps'] : null);
                    ?>

                    <article class="ligne-film">

                        <?php if (!empty($film['afficheURL'])): ?>
                            <img class="affiche"
                                 src="https://image.tmdb.org/t/p/w342<?= htmlspecialchars($film['afficheURL']) ?>"
                                 alt="Affiche de <?= htmlspecialchars($film['titreFilm']) ?>">
                        <?php endif; ?>

                        <div class="contenu-film">
                            <div class="entete-film">
                                <h2>
                                    <?= htmlspecialchars($film['titreFilm']) ?>
                                </h2>
                                <?php if ($note > 0 || !empty($film['coupCoeur'])): ?>
                                    <p class="note-film">
                                        <?= str_repeat('★', $note) ?>
                                        <?php if (!empty($film['coupCoeur'])): ?>
                                            <span class="coup-coeur" title="Coup de cœur">❤️</span>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <p class="infos">
                                <?= htmlspecialchars(implode(' · ', array_filter([$film['realFilm'],$film['anneeFilm'], $duree, $film['genre']]))) ?><br>
                                Vue le : <?= htmlspecialchars($film['date']) ?>

                            </p>
                            <div class="tags-film">
                                <?php foreach ($tagsParVue[$film['idVue']] ?? [] as $tag): ?>
                                    <span class="tag"><?= htmlspecialchars($tag['nomTags']) ?></span>
                                <?php endforeach; ?>
                                <button type="button" class="btn-tag"
                                        data-popup="popup-tags"
                                        data-id_vue="<?= (int) $film['idVue'] ?>">+</button>
                            </div>
                            <p class="avis-film">
                                <?= nl2br(htmlspecialchars($film['avis'] ?? 'Pas encore d\'avis rédigé.')) ?>
                            </p>
                        </div>

                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

<?php include 'tagsForm.php'; ?>
<script src="../asset/js/popup.js"></script>

<?php include '../includes/footer.php'; ?>
