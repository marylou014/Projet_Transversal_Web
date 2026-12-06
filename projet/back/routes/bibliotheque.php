<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/films.php'; // pour formaterDuree()

// Renvoie tous les films de la bibliothèque d'un user (tableau vide si aucun)
function recupererBibliotheque(int $idUser): array
{
    $req = db()->prepare(
        'SELECT f.idFilm, f.titreFilm, f.realFilm, f.genre, f.temps, f.afficheURL, f.anneeFilm,
                v.idVue, v.Statut, v.date,
                a.note, a.coupCoeur, a.Commentaire AS avis
         FROM Vue v
         INNER JOIN Film f ON f.idFilm = v.idFilm
         LEFT JOIN Avis a  ON a.idVue = v.idVue
         WHERE v.idUser = :idUser 
         AND v.statut = "vu"
         ORDER BY v.date DESC'
    );
    $req->execute(['idUser' => $idUser]);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function recupererTags(int $idUser): array
{
    $req = db()->prepare(
        'SELECT Ft.idVue, t.idTags, t.nomTags
         FROM Film_tag Ft
         JOIN Tags t ON Ft.idTags = t.idTags
         JOIN Vue v  ON Ft.idVue = v.idVue
         WHERE t.idUser = :idUser2
         AND v.idUser = :idUser
         ORDER BY t.nomTags'
    );
    $req->execute([
        'idUser'  => $idUser,
        'idUser2' => $idUser, // requete préparer peut avoir qu'un seul nom de var
    ]);

    // On range les tags par film
    $tagsParVue = [];
    foreach ($req->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $tagsParVue[$ligne['idVue']][] = [
            'idTags'  => $ligne['idTags'],
            'nomTags' => $ligne['nomTags'],
        ];
    }

    return $tagsParVue;
}

// Tous les tags d'un membre (pour la liste du popup)
function recupererToutTags(int $idUser): array
{
    $req = db()->prepare('SELECT idTags, nomTags FROM Tags WHERE idUser = :idUser ORDER BY nomTags');
    $req->execute(['idUser' => $idUser]);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}
