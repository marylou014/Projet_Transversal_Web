<?php
// passe par l'api pour la recherche

// Lit le fichier .env
$env = parse_ini_file(__DIR__ . '/../../.env');

// Fonction qui cherche des films.
//  - $recherche : le texte tapé par l'utilisateur
//  - $page : numéro de page des résultats (1 par défaut)
//  - renvoie tjrs un tableau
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