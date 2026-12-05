<?php
// passe par l'api pour la recherche

// Lit le fichier .env
$env = parse_ini_file(__DIR__ . '/../../.env');

// Fonction qui cherche des films.
//  - $recherche : le texte tapé par l'utilisateur
//  - $page : numéro de page des résultats (1 par défaut)
//  - renvoi tjrs un tableau
function rechercherFilms(string $recherche, int $page = 1): array
{
    global $env;

    // requete URL => on encode les valeurs pour pas que y'est de problème
    $url = 'https://api.themoviedb.org/3/search/movie?' . http_build_query([
            'query'         => $recherche,  // le mot-clé cherché
            'include_adult' => 'false',     // pas de contenu adulte
            'language'      => 'fr-FR',     // résultats en français
            'page'          => $page,       // quelle page de résultats
        ]);

    // Initialise une session cURL pour cette URL
    // $ch est le "handle" : on l'utilise dans toutes les fonctions curl
    $ch = curl_init($url);

    // Réglages de la requête
    curl_setopt_array($ch, [
        // Renvoie la réponse dans une variable au lieu de l'afficher directement
        CURLOPT_RETURNTRANSFER => true,

        // En-têtes HTTP envoyés avec la requête
        CURLOPT_HTTPHEADER     => [
            // Authentification : "Bearer" + token (lu dans le .env, jamais en dur).
            'Authorization: Bearer ' . $env['TOKEN_API'],
            // On dit à l'API qu'on veut du JSON en retour
            'accept: application/json',
        ],
    ]);

    // Envoie la requête $body contient la réponse (texte JSON), ou false si la connexion a échoué
    $body = curl_exec($ch);

    // Récupère le code HTTP de la réponse : 200 = OK, 401 = token invalide, 404 = introuvable, 429 = trop de requêtes...
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // si code = 200 return tab vide
    if ($body === false || $status !== 200) {
        return [];
    }

    // Transforme le texte JSON en tableau PHP
    $data = json_decode($body, true);

    return $data['results'] ?? [];
}



// Va chercher les fiches détaillées de PLUSIEURS films en même temps.
function detailsPlusieursFilms(array $ids): array
{
    global $env;

    $multi   = curl_multi_init();   // "gestionnaire" qui lance plusieurs requêtes à la fois
    $handles = [];

    foreach ($ids as $id) {
        $url = 'https://api.themoviedb.org/3/movie/' . (int) $id . '?' . http_build_query([
                'language'           => 'fr-FR',
                'append_to_response' => 'credits',   // pour récupérer le réalisateur
            ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5, // + 5s ca dégage
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $env['TOKEN_API'],
                'accept: application/json',
            ],
        ]);

        curl_multi_add_handle($multi, $ch);  // ajoute la requête à la file
        $handles[$id] = $ch;                 // on garde le handle pour lire la réponse après
    }

    // Lance toutes les requêtes et attend qu'elles soient terminées
    do {
        $statut = curl_multi_exec($multi, $enCours);
        if ($enCours) {
            curl_multi_select($multi);       // patiente sans surcharger le processeur
        }
    } while ($enCours && $statut === CURLM_OK);

    // Récupère chaque réponse
    $resultats = [];
    foreach ($handles as $id => $ch) {
        if (curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) {
            $resultats[$id] = json_decode(curl_multi_getcontent($ch), true);
        }
        curl_multi_remove_handle($multi, $ch);
    }
    curl_multi_close($multi);

    return $resultats;
}

// Extrait le(s) réalisateur(s) d'une fiche détaillée
function trouverRealisateur(array $fiche): string
{
    $realisateurs = [];
    foreach ($fiche['credits']['crew'] ?? [] as $membre) {
        if (($membre['job'] ?? '') === 'Director') {
            $realisateurs[] = $membre['name'];
        }
    }
    return implode(', ', $realisateurs);
}


function formaterDuree(?int $minutes): string
{
    if (!$minutes) {
        return '';
    }
    return intdiv($minutes, 60) . 'h' . str_pad($minutes % 60, 2, '0', STR_PAD_LEFT);
}
