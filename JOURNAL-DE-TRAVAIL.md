# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | 19 / A|
| Date du TD |2026-12-15 |
| Dépôt Git (URL) | https://github.com/kevinrakoto52-a11y/ecommerce-20261215.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) |tokiniainasam
tokiniainasam
tokiniainasam |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/kevinrakoto52-a11y/ecommerce-20261215.git|

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAKOTOMALALA  | Henintsoa Kevin|4982 |kevinrakoto52@gmail.com |KevinHH kevinrakoto52@gmail.com |
| 2 |RAMANANTSOA |Tokiniaina Eric Samoelina |4956 |tokiniainasam@icloud.com | tokiniainas tokiniainasam@icloud.com |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Tokiniaina|Kevin |terminé | 2.1/2.2|
| 1 | Table `categorie`, menu issu de la base | Kevin|pdf |en cours | |
| 2 | Table `produit`, liste des produits d'une catégorie | Tokiniaina| |non fait | |
| 3 | Fiche produit | Kevin| | non fait| |
| 4 | Backoffice : ajout et liste |Tokiniaina | | non fait| |
| 5 | Backoffice : modification |Kevin | | non fait| |
| 6 | Backoffice : suppression, photos multiples |Tokiniaina | | non fait| |
| 7 | CRUD catégorie, validations | Kevin| | non fait| |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026| 14:47| 15:50| Tokiniaina RAMANANTSOA| 0|Installation FlightPHP, layout, header, footer, chemins `/assets` | app/partials/footer.php et header.php /home.php /layout.php public/index.php|[etape-0] | OK |
| 15/12/2026| 15:11|16:11 |RAKOTOMALALA Henintsoa Kevin | 1|Jeu de données |public/index,/partielsheader,/sql/schema,data/shop.db|[etap-1]|OK |

| 15/12/2026| 16:00|16:35 |RAKOTOMALALA Henintsoa Kevin | 2|Produits|/models/categorie,produit, sql/schema|[etap-2]|OK |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 202612115
- **Auteur :** Tokiniaina RAMANANTSOA
- **Outil et modèle :** Claude sonnet5.5 moyen
- **Étape concernée :** 0
- **Objectif visé :** implementation rapide

**Prompt envoyé :**

```text
    Donne une copie indicative des donnes de template dans limplementation ecommerce selon l'architecture
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Correspondance entre le template et l'architecture :

template/                       ecommerce/
  assets/            ->           public/assets/          (copie telle quelle)
  index.html         ->           app/views/layout.php    (head + scripts)
                                  app/views/partials/header.php   (lignes 36-93)
                                  app/views/home.php              (lignes 95-741)
                                  app/views/partials/footer.php   (lignes 743-800)
  products.html      ->           app/views/produits.php  (bloc .item, étape 2)
  single-product.html ->          app/views/fiche.php     (étape 3)
  about/contact      ->           ignorés

Ce qui n'existe pas dans le template et que tu crées :

ecommerce/
  public/index.php        (routes)
  public/uploads/         (photos du backoffice)
  app/models/             (categorie.php, produit.php)
  app/views/admin/        (vues du backoffice)
  data/shop.db            (SQLite)
  sql/schema.sql

**Utilisation de la réponse :** `utilisée après modification` 

- **Modifications faites par l'étudiant et raison :** reponse des donnes
- **Vérification :** comment la réponse a été testée test dans le navigateur
- **Fichier(s) et commit concernés :**[etape-0] mise en place
- **Explication personnelle :** Quand on ouvre une adresse, `index.php` regarde quelle route correspond (ici `/`) et lance la fonction `page()`. Celle-ci prépare le header, le footer et la page `home`, puis le `layout.php` les met bout à bout pour donner la page finale.

### Prompt n° 2

- **Date et heure :*16:11*
- **Auteur :*RAKOTOMALALA Henintsoa Kevin*
- **Outil et modèle :*Gemini*
- **Étape concernée :*etap-2*
- **Objectif visé :*Créer des donées rapidement*

**Prompt envoyé :**

```Donnez des donnez dans produits(id,nom,pris,description,note,photo,categorie_id)
```

**Réponse de l'IA (résumé) :*
Voici le bloc INSERT avec les premières données (Classic Spring, Air Force 1 X, Love Nana 20, etc.) :*

> ...

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 |Tokiniaina |0 | modifiée| [etape-0] mise en place|
| 2 | | | | |


## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :
     6  KevinHH <kevinrakoto52@gmail.com>
     3  tokiniainas <tokiniainsam@icloud.com>

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| Tokiniaina | 2 | 10%| mise en place|
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | |Parce qu'un chemin relatif est résolu par le navigateur à partir de l'URL de la page courante, alors qu'un chemin qui commence par / est résolu à partir de la racine du site. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui| pas de reste|
| 1 | | |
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
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées

