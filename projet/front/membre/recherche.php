<?php

// Charge la fonction rechercherFilms().
require_once __DIR__ . '/../../back/routes/films.php';
// charges les fonctions pour les details
require_once __DIR__ . '/../../back/routes/filmAvis.php';

// Récupère ce que l'utilisateur a tapé dans le champ
$q = trim($_GET['q'] ?? ''); // trim() enlève les espaces début /fin

// Si l'utilisateur a tapé quelque chose => interroge l'API
$films = $q !== '' ? rechercherFilms($q) : [];
$films = array_slice($films, 0, 12);   // garde les 12 premiers trop loong si +

// Une seule vague de requêtes parallèles pour tous les films de la page
$ids     = array_column($films, 'id');
$details = $ids ? detailsPlusieursFilms($ids) : [];

// Notes moyennes + derniers avis des autres users
$stats     = $ids ? statsAvisFilms($ids) : [];
$avisFilms = $ids ? derniersAvisFilms($ids) : [];


include '../includes/header.php';
?>

<link rel="stylesheet" href="../asset/css/style.css">
<link rel="stylesheet" href="../asset/css/header.css">
<link rel="stylesheet" href="../asset/css/footer.css">
<link rel="stylesheet" href="../asset/css/recherche.css">
<link rel="stylesheet" href="../asset/css/popup.css">
<link rel="stylesheet" href="../asset/css/filmDetails.css">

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

        <!-- confirmation ajout film -->
        <?php if (isset($_GET['ajoute'])): ?>
            <p class="message" id="m-ok">Film ajouté à ta bibliothèque !</p>
        <?php elseif (isset($_GET['erreur'])): ?>
            <p class="message" id="m-ko">Impossible d'ajouter ce film, réessaie.</p>
        <?php endif; ?>


        <?php if ($q !== ''): ?>

            <?php if (empty($films)): ?>
                <p class="message">Aucun résultat pour « <?= htmlspecialchars($q) ?> ».</p>

            <?php else: ?>
                <section class="liste-films">
                    <?php foreach ($films as $film): ?>
                        <?php
                        // Fiche détaillée de CE film (vide si pas marché)
                        $d = $details[$film['id']] ?? [];
                        $genres = implode(', ', array_column($d['genres'] ?? [], 'name'));
                        $temps = formaterDuree($d['runtime'] ?? null);
                        $real = trouverRealisateur($d);
                        ?>

                        <div class="film-card">

                            <?php if (!empty($film['poster_path'])): ?>
                                <img class="img-film"
                                     src="https://image.tmdb.org/t/p/w342<?= htmlspecialchars($film['poster_path']) ?>"
                                     alt="Affiche de <?= htmlspecialchars($film['title']) ?>">
                            <?php endif; ?>

                            <div class="infos-film">
                                <h2 class="nom-film"><?= htmlspecialchars($film['title']) ?></h2>
                                <p class="real-film"><?= htmlspecialchars($real) ?></p>
                                <div class="ligne-chiffre">
                                    <span class="annee-film">
                                        <?= htmlspecialchars(substr($film['release_date'] ?? '', 0, 4)) ?>
                                    </span>
                                    <div class="temps">
                                        <span class="temps-film"><?= htmlspecialchars($temps) ?></span>
                                    </div>
                                </div>
                                <p class="resume-film"><?= htmlspecialchars($film['overview'] ?? '') ?></p>
                                <p class="genres-film"><?= htmlspecialchars($genres) ?></p>

                                <!-- btn de la pop-up détails de CE film -->
                                <button type="button" class="btn-details"
                                        data-popup="popup-film-<?= (int) $film['id'] ?>">...</button>

                            </div>

                            <!-- from du bouton ajout qui doit recup les infos films pour les mettres dans la BDD -->
                            <form action="ajoutFilm.php" method="post" class="form-ajout">
                                <input type="hidden" name="id_film" value="<?= (int) $film['id'] ?>">
                                <input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>">
                                <button type="submit" class="btn-ajout"
                                        title="Ajouter à ma bibliothèque"
                                        aria-label="Ajouter <?= htmlspecialchars($film['title']) ?> à ma bibliothèque">+</button>
                            </form>

                        </div>
                        <?php include 'film.php'; ?>

                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </main>

<script src="../asset/js/popup.js"></script>
<?php include '../includes/footer.php'; ?>
