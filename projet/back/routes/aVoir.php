<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/films.php'; // pour formaterDuree()

// Renvoie tous les films de la bibliothèque d'un user (tableau vide si aucun)
function recupererBibliotheque(int $idUser): array
{
    $req = db()->prepare(
        'SELECT f.idFilm, f.titreFilm, f.realFilm, f.genre, f.temps, f.resume, f.afficheURL, f.anneeFilm,
                v.idVue, v.Statut, v.date,
                a.note, a.coupCoeur, a.Commentaire AS avis
         FROM Vue v
         INNER JOIN Film f ON f.idFilm = v.idFilm
         LEFT JOIN Avis a  ON a.idVue = v.idVue
         WHERE v.idUser = :idUser 
         AND v.statut = "a_voir"
         ORDER BY v.date ASC'
    );
    $req->execute(['idUser' => $idUser]);

    return $req->fetchAll(PDO::FETCH_ASSOC);
}