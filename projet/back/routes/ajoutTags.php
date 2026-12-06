<?php
require_once __DIR__ . '/../bootstrap.php';

$user = page_connexion_requise(); // recup des données de l'user

// veut que du POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /membre/bibliotheque.php');
    exit;
}

try {
    $pdo = db();

    // on vérifie que la vue appartient bien à l'user
    $req_vue = $pdo->prepare('SELECT idVue FROM Vue WHERE idVue = :idVue AND idUser = :idUser');

    $req_vue->execute([
        'idVue' => $_POST['id_vue'],
        'idUser' => $user['id']
    ]);

    if ($req_vue->fetchColumn() === false) {
        header('Location: /membre/bibliotheque.php?erreur=1');
        exit;
    }

    // ---- on récupère l'id du tag ----

    // l'user crée un nouveau tag
    if ($_POST['action'] === 'creer') {

        // trim enlève les espaces au début et à la fin
        $nom = trim($_POST['nouveau_tag']);

        // si vide, on s'arrête
        if ($nom === '') {
            header('Location: /membre/bibliotheque.php?erreur=1');
            exit;
        }

        // on regarde si le tag existe déjà pour cet user
        $req_tag = $pdo->prepare('SELECT idTags FROM Tags WHERE nomTags = :nom AND idUser = :idUser');

        $req_tag->execute([
            'nom' => $nom,
            'idUser' => $user['id']
        ]);

        $idTag = $req_tag->fetchColumn();

        // s'il n'existe pas, on le crée
        if ($idTag === false) {
            $req_insert = $pdo->prepare('INSERT INTO Tags (nomTags, idUser) VALUES(:nom, :idUser)');

            $req_insert->execute([
                'nom' => $nom,
                'idUser' => $user['id']
            ]);

            // on récup l'id du tag qu'on vient de créer
            $idTag = $pdo->lastInsertId();
        }
    }
    // l'user choisit un tag existant
    else {
        $idTag = $_POST['id_tag'];
    }

    // ---- on ajoute le tag sur le film ----

    // vérif si déjà la
    $req_verif = $pdo->prepare('SELECT idVue FROM Film_tag WHERE idVue = :idVue AND idTags = :idTag');

    $req_verif->execute([
        'idVue' => $_POST['id_vue'],
        'idTag' => $idTag
    ]);

    // si pas encore, on l'ajoute
    if ($req_verif->fetchColumn() === false) {
        $req = $pdo->prepare('INSERT INTO Film_tag(idVue, idTags) VALUES(:idVue, :idTag)');

        $req->execute([
            'idVue' => $_POST['id_vue'],
            'idTag' => $idTag
        ]);
    }

    // tout a marché
    header('Location: /membre/bibliotheque.php?tag_ok=1');
} catch (PDOException $e) {
    // problème en base, on n'affiche pas l'erreur
    header('Location: /membre/bibliotheque.php?erreur=1');
}
exit;