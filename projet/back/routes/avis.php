<?php
require_once __DIR__ . '/../bootstrap.php';

$user = page_connexion_requise(); //recup des donnée de l'user

// veut que du POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /membre/aVoir.php');
    exit;
}

try {
    $pdo = db();

    // vérif si déjà dans la base
    $req_verif = $pdo->prepare('SELECT idAvis FROM Avis WHERE idVue = :idVue');

    $req_verif->execute ([
        'idVue' => $_POST['id_vue']
    ]);

    $idAvis = $req_verif->fetchColumn();

    // si pas d'avis enregistrer on en ajoute
    if ($idAvis === false){

        // on récup le coup de coeur car on veut ou true / false (0 ou 1)
        if ($_POST['coup_coeur'] !== null){
            $coupCoeur = 1;
        }
        else {
            $coupCoeur = 0;
        }

        // requete préparer
        $req = $pdo-> prepare(
            'INSERT INTO Avis(idVue, note, coupCoeur, Commentaire, idUser) 
                VALUES(:idVue, :note, :couCoeur, :commentaire, :idUser)');

        $req -> execute([
            'idVue' => $_POST['id_vue'],
            'note' => $_POST['note'],
            'couCoeur' => $coupCoeur,
            'commentaire' => $_POST['commentaire'],
            'idUser' => $user['id']
        ]);

        // on bascule le film en vue + la date
        $req_update = $pdo->prepare('UPDATE Vue SET Statut = :Statut, date = :date WHERE idVue = :idVue');

        $req_update -> execute([
            'idVue' => $_POST['id_vue'],
            'date' => $_POST['date'],
            'Statut' => 'vu',
        ]);
    }

    // tous a marcher
    header('Location: /membre/aVoir.php?'. '&ajoute=1');
} catch (PDOException $e) {
    // Problème en base note l'errreur mais l'affice pas
    header('Location: /membre/aVoir.php?'. '&erreur=1');

}
exit;
