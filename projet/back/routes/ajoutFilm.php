<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/films.php';

$user = page_connexion_requise(); //recup des donnée de l'user

// veut que du POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /membre/recherche.php');
    exit;
}

// la recherche de l'utilisateur qui vient de recherche.php
$q = $_POST['q'] ?? '';


// Récupère l'id du film
$idTmdb = (int) ($_POST['id_film'] ?? 0);


// reprend les info via api (Tmdb)
$detailsFilm =  $idTmdb > 0 ? detailsPlusieursFilms([$idTmdb]) : [];
$film = $detailsFilm[$idTmdb] ?? null;


// ca marche pas
if ($film === null || empty($film['id'])) {
    header('Location: /membre/recherche.php?q=' . urlencode($q) . '&erreur=1');
    exit;
}

// ca marche => recup les valeur
$date   = $film['release_date'] ?? '';
$annee  = $date !== '' ? (int) substr($date, 0, 4) : null;      // que année
$genres = implode(', ', array_column($film['genres'] ?? [], 'name'));

try {
    // requete préparer sql
    $pdo = db();

    // vérif si déjà en base
    $req_verif = $pdo->prepare('SELECT idFilm FROM Film WHERE id_tmdb = :id_tmdb');

    $req_verif->execute ([
        'id_tmdb' => $film['id'],
    ]);

    $idFilm = $req_verif->fetchColumn();

    //si déjà dans la base
    if ($idFilm !== false ) {
        echo 'déja dans enregistrer';
        // ajoute juste dans la base de l'user
        $req_user = $pdo->prepare(
            'INSERT INTO Vue ( idUser, idFilm, Statut)
                VALUES (:idUser, :idFilm, :statut)'
        );

        $req_user->execute([
            'idUser' => $user['id'],
            'idFilm' => $idFilm,
            'statut' => 'a voir'
        ]);
    }

    // si nouveaux
    else {
        $req = $pdo->prepare(
            'INSERT INTO Film (id_tmdb, titreFilm, realFilm, genre, temps, resume, afficheURL, anneeFilm)
         VALUES (:id_tmdb, :titreFilm, :realFilm, :genre, :temps, :resume, :afficheURL, :anneeFilm)'
        );

        $req->execute([
            ':id_tmdb'     => $film['id'],
            ':titreFilm'  => $film['title'],
            ':realFilm'   => trouverRealisateur($film),
            ':genre'      => $genres,
            ':temps'      => $film['runtime'] ?? null,
            ':resume'     => $film['overview'] ?? '',
            ':afficheURL' => $film['poster_path'] ?? '',
            ':anneeFilm'  => $annee,
        ]);

        // puis ajoute dans la base de l'user
        $req_user = $pdo->prepare(
            'INSERT INTO Vue ( idUser, idFilm, Statut)
                VALUES (:idUser, :idFilm, :statut)'
        );

        $req_user->execute([
            'idUser' => $user['id'],
            'idFilm' => $idFilm,
            'statut' => 'a voir'
        ]);
    }


    // tous a marcher
    header('Location: /membre/recherche.php?q=' . urlencode($q) . '&ajoute=1');
} catch (PDOException $e) {
    // Problème en base note l'errreur mais l'affice pas
    header('Location: /membre/recherche.php?q=' . urlencode($q) . '&erreur=1');
    echo 'Erreur SQL : ' . $e->getMessage();

}
exit;