# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 A |
| Date du TD |15-12-2026 |
| Dépôt Git (URL) |https://github.com/lalainaandriana0-spec/TD-Ecommerce.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant |https://192.168.20.5/ETU004796/ecommerce-20261215.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |RABENANDRASANA | Lalaina Andrianina| ETU004796| |lalainaandriana0-spec |
| 2 |RANOASY |Safidimahafaka Antonio | ETU004897| |tonionoasy-ai |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Antonio RANOASY | ChatGPT | fait | b37c9a4  |
| 1 | Table `categorie`, menu issu de la base | Lalaina RABENANDRASANA | Claude | fait |9e98d2b  |
| 2 | Table `produit`, liste des produits d'une catégorie | | | | |
| 3 | Fiche produit | | | | |
| 4 | Backoffice : ajout et liste | | | | |
| 5 | Backoffice : modification | | | | |
| 6 | Backoffice : suppression, photos multiples | | | | |
| 7 | CRUD catégorie, validations | | | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 15:30 | 16:00 | Antonio RANOASY | 0 | Préparation de l'arborescence du projet, copie des assets du template et début de l'intégration avec FlightPHP | `public/assets/`, `public/index.php`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `public/.htaccess` |  b37c9a4 | OK |
| 15/12/2026 | 16:10 | 16:30| Lalaina RABENANDRASANA | 1 | Création de la table `categorie` avec les catégories de départ, de la fonction `liste_categories()` et du menu du header généré par une boucle | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `public/index.php`, `app/views/partials/header.php` |9e98d2b  |OK |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15-12-2026
- **Auteur :** RANOASY Safidimahafaka Antonio
- **Outil et modèle :** ChatGPT
- **Étape concernée :** Étape 0 
- **Objectif visé :** Rapidité et efficacité dans le travail

**Prompt envoyé :**

```text
Donne-moi toutes les commandes pour copier dans le dossier ecommerce les fichiers utiles du template et créer l'arborescence demandée pour FlightPHP.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a fourni les commandes `mkdir -p` pour créer les dossiers du projet, puis les commandes `cp` pour copier le dossier `assets` du template dans `public/assets/`. Elle a également indiqué comment vérifier l'arborescence avec `tree`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune modification importante des commandes.
- **Vérification :** Vérification de l'arborescence avec `tree` et contrôle de la présence des fichiers copiés.
- **Fichier(s) et commit concernés :** `public/assets/` et les dossiers créés dans `ecommerce/`. Commit à renseigner après validation.
- **Explication personnelle :** La commande `mkdir -p` crée les dossiers nécessaires au projet. La commande `cp -r` copie les fichiers du template dans le dossier public pour que le navigateur puisse charger les CSS, les images et les fichiers JavaScript.

### Prompt n° 2

- **Date et heure :** 15-12-2026
- **Auteur :** RABENANDRASANA Lalaina Andrianina
- **Outil et modèle :** Claude Sonnet 5.5
- **Étape concernée :** Étape 1
- **Objectif visé :** Faire réaliser l'étape 1 (catégories et menu issu de la base)

**Prompt envoyé :**

```text
guide moi  dans l'étape 1 de mon projet
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA n'a pas écrit le code. Elle a expliqué les points de l'étape 1 d'après le sujet : table `categorie` dans `sql/schema.sql`, fonction `liste_categories()` dans `app/models/categorie.php`, appel dans `page()` et boucle `foreach` dans `partials/header.php`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**



**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `public/index.php`, `app/views/partials/header.php`. Commit à renseigner.
- **Explication personnelle :**

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | RANOASY Safidimahafaka Antonio | 0  | Utilisée telle quelle | b37c9a4  |
| 2 | RABENANDRASANA Lalaina Andrianina | 1 | Utilisée telle quelle | 9e98d2b |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | Un chemin relatif est cherché à partir de l'URL affichée : sur `/categorie/1`, le navigateur irait chercher `/categorie/assets/...`, qui n'existe pas. Avec le `/` au début, le chemin part toujours de la racine du site. | Sans `/`, le chemin dépend de la page affichée, donc les CSS, JS et images ne se chargent plus sur des routes comme `/produit/3`. Avec `/assets/...`, le dossier visé est toujours `public/assets/`, quelle que soit l'URL. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | Faire apparaître le menu des catégories sur toutes les pages. Il fallait appeler `liste_categories()` dans la fonction `page()` plutôt que dans chaque route, pour que le header reçoive toujours `$categories`. | Découper le template en `layout.php`, `header.php` et `footer.php`. Il fallait comprendre comment `Flight::render` injecte chaque partie dans le layout avec `$header`, `$contenu` et `$footer`. |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui|  |
| 1 |oui | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
