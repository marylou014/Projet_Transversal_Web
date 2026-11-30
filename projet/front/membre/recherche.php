<?php

// Charge la fonction rechercherFilms().
require_once __DIR__ . '/../../back/routes/films.php';

// Récupère ce que l'utilisateur a tapé dans le champ
$q = trim($_GET['q'] ?? ''); // trim() enlève les espaces début /fin

// Si l'utilisateur a tapé quelque chose => interroge l'API
$films = $q !== '' ? rechercherFilms($q) : [];

include '../includes/header.php';
?>

<link rel="stylesheet" href="../asset/css/style.css">
<link rel="stylesheet" href="../asset/css/header.css">
<link rel="stylesheet" href="../asset/css/footer.css">
    <link rel="stylesheet" href="../asset/css/recherche.css">

    <main>
        <search class="zone-recherche">
            <h1>Rechercher un film</h1>

            <form action="recherche.php" method="get" class="form-recherche">

                <input type="search" id="champ-recherche" name="q"
                       placeholder="Titre du film..." required
                       value="<?= htmlspecialchars($q) ?>" />

                <button type="submit" class="btn-submit">Rechercher</button>
            </form>
        </search>

        <?php if ($q !== ''): ?>

            <?php if (empty($films)): ?>
                <p class="message">Aucun résultat pour « <?= htmlspecialchars($q) ?> ».</p>

            <?php else: ?>
                <section class="liste-films">
                    <?php foreach ($films as $film): ?>

                        <div class="film-card">

                            <?php if (!empty($film['poster_path'])): ?>
                                <img class="img-film"
                                     src="https://image.tmdb.org/t/p/w342<?= htmlspecialchars($film['poster_path']) ?>"
                                     alt="Affiche de <?= htmlspecialchars($film['title']) ?>">
                            <?php endif; ?>

                            <div class="infos-film">
                                <h2 class="nom-film"><?= htmlspecialchars($film['title']) ?></h2>
                                <p class="annee-film"><?= htmlspecialchars(substr($film['release_date'] ?? '', 0, 4)) ?></p>
                                <p class="resume-film"><?= htmlspecialchars($film['overview'] ?? '') ?></p>
                            </div>

                            <!-- from du bouton ajout qui doit recup les infos films pour les mettres dans la BDD -->
                            <form action="ajouterFilm.php" method="post" class="form-ajout">
                                <input type="hidden" name="id_film" value="<?= (int) $film['id'] ?>">
                                <button type="submit" class="btn-ajout"
                                        title="Ajouter à ma bibliothèque"
                                        aria-label="Ajouter <?= htmlspecialchars($film['title']) ?> à ma bibliothèque">+</button>
                            </form>

                        </div>

                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </main>

<?php include '../includes/footer.php'; ?>