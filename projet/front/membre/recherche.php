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

    <main>
        <search>
            <form action="recherche.php" method="get">
                <label for="champ-recherche">Rechercher un film</label>

                <input type="search" id="champ-recherche" name="q"
                       placeholder="Mot-clé..." required
                       value="<?= htmlspecialchars($q) ?>" />

                <button type="submit">Rechercher</button>
            </form>
        </search>


        <?php if ($q !== ''):
            // affiche résultat si recherche
        ?>
            <?php if (empty($films)): ?>
                <p>Aucun résultat pour « <?= htmlspecialchars($q) ?> ».</p>

            <?php else: ?>
                <?php foreach ($films as $film): ?>
                    <article>

                        <?php if (!empty($film['poster_path'])): // teste si poster ?>
                            <img src="https://image.tmdb.org/t/p/w185<?= htmlspecialchars($film['poster_path']) ?>"
                                 alt="Affiche de <?= htmlspecialchars($film['title']) ?>">
                        <?php endif; ?>

                        <h2><?= htmlspecialchars($film['title']) ?></h2>

                        <p><?= htmlspecialchars(substr($film['release_date'] ?? '', 0, 4))
                            // récup que l'année du film pas toute la date?></p>

                        <p><?= htmlspecialchars($film['overview'] ?? '') ?></p>

                    </article>
                <?php endforeach; ?>
            <?php endif; ?>

        <?php endif; ?>
    </main>

<?php include '../includes/footer.php'; ?>