# 🍿 PopcornClub

> Ajoute tes films, entre cinéphiles.

PopcornClub est une application web de suivi de films : on y construit sa bibliothèque personnelle (films vus / à voir), on note et commente ses films, on lit les avis des autres membres et on suit ses statistiques. Les informations des films viennent automatiquement de l'API **TMDB**.

Projet transversal réalisé par **Marylou Dumas** et **Alexis Andries** (EPSI, B2, 2025-2026).

---

## 🎯 Objectifs

1. **Ajouter** les films qu'on a vus, alimentés automatiquement par l'API TMDB.
2. **Catégoriser** : bibliothèque personnelle, films à voir, notes, avis et tags.
3. **Partager** : chaque membre peut lire les avis des autres et la moyenne des notes d'un film.
4. **Motiver** grâce aux statistiques (et, à terme, aux suggestions personnalisées).

---

## ✅ État d'avancement

| Fonctionnalité | État |
| --- | --- |
| Inscription, connexion, déconnexion (sessions PHP) | ✅ |
| Deux rôles : membre et administrateur | ✅ |
| Administrateur : lister, créer, modifier, désactiver, supprimer un membre | ✅ |
| Recherche d'un film via TMDB | ✅ |
| Ajout d'un film dans la liste « à voir » (infos récupérées depuis TMDB) | ✅ |
| Passage de « à voir » à « vu » en notant le film (note, avis, coup de cœur, date) | ✅ |
| Bibliothèque personnelle avec notes, avis et tags | ✅ |
| Tags : créer un tag, en choisir un existant, l'associer à un film | ✅ |
| Note moyenne et derniers avis des autres membres (pop-up de détails dans la recherche) | ✅ |
| Statistiques : films vus / à voir, avis, coups de cœur, note moyenne, temps total, genres préférés | ✅ |
| Retirer un film de sa bibliothèque | 🚧 à faire |
| Modifier / supprimer sa note et son avis | 🚧 à faire |
| Filtrer sa bibliothèque par tag | 🚧 à faire |
| Suggestions personnalisées | 🚧 à faire |

---

## 🎨 Identité visuelle

| Rôle | Couleur |
| --- | --- |
| Fond | `#F7F5F0` (crème) |
| Primaire | `#E11D48` (rouge rideau de cinéma) |
| Secondaire | `#f0b622` (jaune doré) |
| Tertiaire | `#1E3A8A` (bleu nuit / indigo) |
| Texte | `#01021f` (noir bleuté) |

---

## 👥 Rôles

| Rôle | Droits |
| --- | --- |
| **Administrateur** | Gérer les comptes membres + toutes les fonctions d'un membre |
| **Membre** | Gérer sa bibliothèque et sa liste « à voir », noter, commenter, consulter les avis des autres et ses statistiques |

Un utilisateur non connecté n'a accès à rien d'autre que la page d'accueil (connexion / inscription).

---

## 🛠️ Technologies

| Front | Back | Base de données | API externe |
| --- | --- | --- | --- |
| HTML, CSS, JavaScript, PHP | PHP (sans framework) | MariaDB 10.11 | TMDB |

- Le front est rendu côté serveur en PHP ; le JavaScript (`fetch`) sert aux formulaires de connexion/inscription, à l'espace administrateur et aux statistiques.
- Le back expose une petite API JSON sur `/api/...` (`projet/back/index.php` appelle le bon fichier de `routes/`) et fournit des fonctions partagées (`bootstrap.php`).
- L'appel à TMDB se fait en **cURL natif** (pas de librairie, pas de Composer).

---

## 📁 Structure du projet

```
Projet_Transversal_Web/
└── projet/
    ├── .env                           # (non versionné) accès BDD + clés TMDB
    │
    ├── database/
    │   └── schema.sql                 # Tables + contraintes + jeu de test (3 comptes, 3 films)
    │
    ├── back/                          # Logique serveur + API JSON
    │   ├── index.php                  # Point d'entrée : /api/<route> → routes/<route>.php
    │   ├── bootstrap.php              # Connexion PDO, session, réponses JSON, gardes d'accès (connexion / rôle)
    │   └── routes/
    │       ├── auth.php               # Connexion (POST) / utilisateur connecté (GET)
    │       ├── inscription.php        # Créer un compte membre depuis la page d'accueil
    │       ├── gesMembres.php         # CRUD des membres (administrateur uniquement)
    │       ├── films.php              # TMDB : recherche, fiches détaillées (cURL multi), réalisateur, durée
    │       ├── ajoutFilm.php          # Enregistre un film (TMDB → table Film) et l'ajoute en « à voir »
    │       ├── aVoir.php              # Lecture des films « à voir » du membre
    │       ├── bibliotheque.php       # Lecture des films « vus », de leurs tags et des tags du membre
    │       ├── avis.php               # Ajoute note + avis + coup de cœur et passe le film en « vu »
    │       ├── filmAvis.php           # Note moyenne et derniers avis de tous les membres
    │       ├── ajoutTags.php          # Crée un tag ou en choisit un, puis l'associe à un film
    │       ├── statistiques.php       # Chiffres et genres préférés du membre connecté
    │       ├── sante.php              # Test : le back et la BDD répondent-ils ?
    │
    └── front/                         # Pages affichées + ressources (racine du site)
        ├── index.php                  # Page d'accueil : rideau, présentation, connexion / inscription
        ├── connexion.php              # Formulaires à onglets (inclus dans index.php)
        ├── deconnexion.php            # Vide la session et retourne à l'accueil
        │
        ├── includes/
        │   ├── header.php             # Barre de navigation (accueil, bibliothèque, à voir, statistiques, ajouter)
        │   └── footer.php             # Pied de page
        │
        ├── membre/                    # Espace membre
        │   ├── homeMem.php            # Accueil membre : bienvenue, compteurs, raccourcis
        │   ├── recherche.php          # Recherche TMDB, cartes de films, bouton « + » pour ajouter
        │   ├── film.php               # Pop-up détails d'un film : note moyenne + avis des autres
        │   ├── aVoir.php              # Mes films à voir + bouton « Noter le film »
        │   ├── avisForm.php           # Pop-up du formulaire d'avis (note, coup de cœur, date, commentaire)
        │   ├── bibliotheque.php       # Mes films vus : notes, avis, tags
        │   ├── tagsForm.php           # Pop-up pour créer / choisir un tag
        │   ├── statistiques.php       # Page statistiques (remplie par statistique.js)
        │   ├── avis.php               # (relais) appelle back/routes/avis.php
        │   ├── ajoutFilm.php          # (relais) appelle back/routes/ajoutFilm.php
        │   └── ajoutTags.php          # (relais) appelle back/routes/ajoutTags.php
        │
        ├── admin/                     # Espace administrateur
        │   ├── homeAdmin.php          # Accueil admin
        │   ├── membres.php            # Tableau des membres (désactiver / supprimer)
        │   └── membreForm.php         # Formulaire de création / modification d'un compte
        │
        └── asset/
            ├── css/
            │   ├── style.css          # Styles généraux (couleurs, typographie)
            │   ├── header.css         # Navigation
            │   ├── footer.css         # Pied de page
            │   ├── ...
            ├── js/
            │   ├── accueil.js         # Rideau + apparition des cartes
            │   ├── connexion.js       # Onglets + connexion / inscription sans rechargement (fetch)
            │   ├── statistique.js     # Charge /api/statistiques et dessine les barres de genres
            │   ├── admin.js           # Désactiver / supprimer + formulaire de compte (fetch)
            │   └── popup.js           # Ouvre / ferme les pop-ups et les pré-remplit
            └── img/
```
 
> 🔗 Les pages du front appellent les fonctions du back avec `require` (ex. `back/routes/bibliotheque.php`), tandis que le JavaScript passe par l'API (`fetch('/api/statistiques')`).

---

## 🗄️ Base de données

Six tables : `Utilisateur`, `Film`, `Vue`, `Avis`, `Tags`, `Film_tag`.

- **Film** : un film n'est enregistré qu'une seule fois (clé unique `id_tmdb`), même si plusieurs membres l'ont ajouté.
- **Vue** : le lien « tel membre a tel film dans sa bibliothèque », avec son statut `vu` ou `a_voir`. Un film est donc soit « à voir », soit « vu » pour un membre, jamais les deux, jamais en double.
- **Avis** : une note de 0 à 5, un coup de cœur et un commentaire, rattachés à une `Vue` (un seul avis par film et par membre).
- **Tags / Film_tag** : chaque membre crée ses propres tags et les associe à ses films.

Les règles de gestion sont appliquées directement par la base (clés uniques, `CHECK`, clés étrangères avec `ON DELETE CASCADE` ou `RESTRICT`). Elles sont repérées par « RÈGLE n° » dans `schema.sql`.

---

## 🚀 Installation

Le projet tourne sur la VM du projet (PHP + MariaDB), avec le dossier `projet/` placé dans `/opt/projet`.

1. **Récupérer le code**
   ```bash
   git clone https://github.com/marylou014/Projet_Transversal_Web.git
   ```
2. **Créer la base** : importer le schéma, puis le jeu de test est chargé en même temps.
   ```bash
   mysql -u <utilisateur> -p projet_transversal_web < projet/database/schema.sql
   ```
   ⚠️ Ce fichier **supprime puis recrée** toutes les tables : le relancer efface toutes les données.
3. **Créer le fichier `.env`** à la racine de `projet/` (sur la VM : `/opt/projet/.env`). Il n'est pas versionné (`.gitignore`).
   ```ini
   DB_TYPE=mariadb
   DB_HOST=...
   DB_PORT=3306
   DB_NAME=projet_transversal_web
   DB_USER=...
   DB_PASSWORD=...
   API=<clé API TMDB>
   TOKEN_API=<jeton d'accès TMDB>
   ```
   Les clés TMDB se créent sur [themoviedb.org](https://developer.themoviedb.org/docs/getting-started).
4. **Servir l'application** : `projet/front/` est la racine du site et les adresses `/api/...` doivent être dirigées vers `projet/back/index.php` (déjà configuré sur la VM du projet).
5. **Vérifier** : `GET /api/sante` doit répondre `{"backend":"ok", ... "bdd":"ok"}`.

---

## 🔑 Comptes de test

Mots de passe de **test uniquement**, à changer en production.

| Identifiant | E-mail | Mot de passe | Rôle |
| --- | --- | --- | --- |
| `admin` | admin@popcornclub.test | `Admin123!` | Administrateur |
| `alexis` | alexis@popcornclub.test | `Membre123!` | Membre |
| `marylou` | marylou@popcornclub.test | `Membre123!` | Membre |

---

## 🔒 Sécurité

- Mots de passe stockés en **hash** (`password_hash` / `password_verify`), jamais en clair.
- Requêtes SQL **préparées** (PDO) partout : pas d'injection SQL.
- Affichage protégé par `htmlspecialchars` / `e()` contre les failles XSS.
- Session : cookie `httponly` + `samesite=Lax`, identifiant de session renouvelé à chaque connexion.
- Pages et routes protégées par `page_connexion_requise()`, `page_admin_requise()` et leurs équivalents API (401 / 403).
- Un administrateur ne peut ni se désactiver, ni se retirer son rôle, ni se supprimer lui-même.
- Clés TMDB et accès BDD dans un `.env` hors dépôt.

---

## 🌱 Pistes d'amélioration

- Terminer les fonctions manquantes : retirer un film, modifier / supprimer un avis, filtre par tag, suggestions personnalisées.
- Séparer les genres dans une table dédiée (aujourd'hui stockés en texte, ex. « Drame, Crime »), pour de meilleures statistiques et de vraies suggestions.
- Vérifier côté serveur que la bibliothèque modifiée appartient bien au membre (déjà fait pour les tags, à reproduire pour les avis) et valider la note côté PHP.
- Ajouter une protection CSRF sur les formulaires.
- Éco-conception : compresser les logos (500 à 700 Ko aujourd'hui), minifier CSS/JS, faire un audit Lighthouse.
- Graphiques (Chart.js) pour les statistiques.
- Nettoyer les fichiers vides ou de test et uniformiser les chemins du header.

---

## 🔗 Ressources

- API TMDB : <https://developer.themoviedb.org/docs/getting-started>
- Dépôt : <https://github.com/marylou014/Projet_Transversal_Web>

---

Projet réalisé en duo : conception, code, et documentation par Marylou Dumas et Alexis Andries.
