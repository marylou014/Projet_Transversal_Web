<?php
require_once __DIR__ . '/../bootstrap.php';

// Moyenne + nombre d'avis de TOUS les users, pour une liste de films.
// $ids = les id TMDB (ceux de la recherche)
// renvoie : [ id_tmdb => ['moyenne' => 4.2, 'nb' => 12], ... ]
function statsAvisFilms(array $ids): array
{
    // 1 "?" = 1 film => IN (?,?,?...)
    $liste = implode(',', array_fill(0, count($ids), '?'));

    try {
        $req = db()->prepare(
            "SELECT Film.id_tmdb, AVG(Avis.note) AS moyenne, COUNT(Avis.idAvis) AS nb
             FROM Avis
             INNER JOIN Vue  ON Vue.idVue   = Avis.idVue
             INNER JOIN Film ON Film.idFilm = Vue.idFilm
             WHERE Film.id_tmdb IN ($liste)
             GROUP BY Film.id_tmdb");

        $req->execute(array_values($ids));
    } catch (PDOException $e) {
        return []; // problème en base : la page s'affiche quand même, sans les notes
    }

    $stats = [];
    foreach ($req->fetchAll() as $ligne) {
        $stats[$ligne['id_tmdb']] = [
            'moyenne' => round((float) $ligne['moyenne'], 1),
            'nb'      => (int) $ligne['nb']
        ];
    }
    return $stats;
}

// Les 5 derniers avis (avec un commentaire) de chaque film.
// renvoie : [ id_tmdb => [ ['nomUser' => ..., 'note' => ..., ...], ... ], ... ]
function derniersAvisFilms(array $ids): array
{
    $liste = implode(',', array_fill(0, count($ids), '?'));

    try {
        $req = db()->prepare(
            "SELECT Film.id_tmdb, Avis.note, Avis.coupCoeur, Avis.Commentaire, Utilisateur.nomUser
             FROM Avis
             INNER JOIN Vue         ON Vue.idVue          = Avis.idVue
             INNER JOIN Film        ON Film.idFilm        = Vue.idFilm
             INNER JOIN Utilisateur ON Utilisateur.idUser = Vue.idUser
             WHERE Film.id_tmdb IN ($liste) AND CHAR_LENGTH(Avis.Commentaire) > 0
             ORDER BY Vue.date DESC");

        $req->execute(array_values($ids));
    } catch (PDOException $e) {
        return [];
    }

    $avis = [];
    foreach ($req->fetchAll() as $ligne) {
        // on garde 5 avis max par film
        if (count($avis[$ligne['id_tmdb']] ?? []) < 5) {
            $avis[$ligne['id_tmdb']][] = $ligne;
        }
    }
    return $avis;
}
