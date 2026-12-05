<?php
require_once __DIR__ . '/../../back/routes/aVoir.php';

$user  = page_connexion_requise();
$films = recupererBibliotheque((int) $user['id']);

include '../includes/header.php';
?>

<link rel="stylesheet" href="../asset/css/style.css">
<link rel="stylesheet" href="../asset/css/header.css">
<link rel="stylesheet" href="../asset/css/footer.css">
<link rel="stylesheet" href="../asset/css/bibliotheque.css">
<link rel="stylesheet" href="../asset/css/avis.css">

<body>
<main>
    <h1>Mes Films à voir</h1>
    <?php if (empty($films)): ?>
        <p class="message">Ta bibliothèque est vide. <a href="recherche.php">Ajoute un film</a></p>
    <?php else: ?>
        <section class="liste-biblio">
            <?php foreach ($films as $film): ?>
                <?php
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
                        </div>

                        <p class="infos">
                            <?= htmlspecialchars(implode(' · ', array_filter([$film['realFilm'],$film['anneeFilm'], $duree, $film['genre']]))) ?>
                        </p>
                        <p class="resume-film">
                            <?= htmlspecialchars($film['resume']) ?>
                        </p>
                    </div>
                    <div class="bouton-avis">
                        <!-- from du bouton ajout avis qui doit recup les infos pour les mettres dans la BDD -->
                        <form action="avisForm.php" method="post" class="form-ajout">
                            <input type="hidden" name="id_film" value="<?= (int) $film['idVue'] ?>">
                            <button type="submit" class="btn-ajout"
                                    title="Ajouter à ma bibliothèque"
                                    aria-label="Ajouter un avis à <?= htmlspecialchars($film['title']) ?>">Noter le film</button>
                        </form>
                    </div>

                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

</main>
<footer>
    <?php
    include '../includes/footer.php';
    ?>
</footer>
</body>

