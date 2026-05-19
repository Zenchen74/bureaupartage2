# TP — Système de réservation BureauPartage

## Contexte

L'application **BureauPartage** permet aux salariés de réserver un poste de travail pour une journée complète. La partie administration est déjà réalisée : gestion des salles, des bureaux et des utilisateurs.

**Votre mission** : implémenter le cœur métier de l'application, c'est-à-dire le système de réservation.

---

## Ce qui est déjà en place

| Élément | Description |
|---|---|
| Entités | `User`, `Salle`, `Bureau`, `Reservation` (avec leurs relations et contraintes d'unicité) |
| CRUD | Salles, Bureaux, Utilisateurs |
| Authentification | Login / logout par formulaire |
| Repositories | `SalleRepository`, `BureauRepository`, `ReservationRepository` (vides pour l'instant) |

Prenez le temps de lire les fichiers suivants avant de commencer :

- `src/Entity/Reservation.php` — les champs et les contraintes d'unicité
- `src/Entity/Bureau.php` — la relation avec `Salle` et `Reservation`
- `src/Repository/BureauRepository.php` — le repository que vous allez enrichir

---

## Objectifs du TP

1. Permettre à un utilisateur de **rechercher les bureaux disponibles** pour une date donnée
2. Permettre de **réserver un bureau** depuis les résultats
3. Afficher la **liste de ses réservations** à venir
4. Afficher les **réservations d'une salle** triées par date

---

## Partie 1 — Recherche de disponibilités

### Étape 1 — Le formulaire de recherche

Créez un Form Type `src/Form/RechercheDisponibiliteType.php`.

Ce formulaire n'est pas lié à une entité (`data_class` sera `null`). Il contient un seul champ :

- `date` de type `DateType`

Quelques points à configurer sur ce champ :
- Le widget doit être de type `single_text` pour obtenir un champ `<input type="date">` en HTML
- La date ne doit pas être dans le passé : explorez la contrainte `GreaterThanOrEqual` avec la valeur `'today'`
- Rendez le champ requis

> **Rappel** : un Form Type sans entité se crée avec `$resolver->setDefaults(['data_class' => null])` et le champ doit être `mapped: false` si vous ne passez pas d'objet au formulaire, **ou** vous pouvez travailler avec un simple tableau en passant `[]` comme donnée initiale.

---

### Étape 2 — Le contrôleur de réservation

Créez `src/Controller/ReservationController.php`.

Déclarez une route `GET|POST /reservation` nommée `app_reservation_index` qui sera la page d'accueil du système de réservation.

Dans cette action :

1. Instanciez et gérez le formulaire de recherche
2. Si le formulaire est soumis et valide, récupérez la date saisie
3. Interrogez le repository (cf. étape 3) pour obtenir les bureaux disponibles
4. Transmettez les résultats au template

Pour l'instant, passez un tableau vide `[]` en attendant la méthode du repository.

---

### Étape 3 — La requête de disponibilité (Repository)

C'est l'étape clé du TP. Dans `src/Repository/BureauRepository.php`, ajoutez une méthode :

```
findDisponibles(\DateTimeImmutable $date): array
```

**Objectif** : retourner tous les bureaux qui n'ont **pas** de réservation pour la date donnée.

Pour écrire cette requête en DQL (Doctrine Query Language), vous avez deux approches possibles. Réfléchissez à celle qui vous semble la plus lisible :

**Approche A — Sous-requête NOT IN**

Sélectionnez les bureaux dont l'identifiant n'est pas dans la liste des identifiants de bureaux déjà réservés ce jour-là. Vous aurez besoin de deux `createQueryBuilder` imbriqués, ou d'une sous-requête DQL en chaîne.

**Approche B — LEFT JOIN avec filtre IS NULL**

Faites une jointure entre `Bureau` et ses `reservations` en filtrant sur la date (`WITH r.date = :date`). Un bureau est disponible si le résultat de la jointure est `NULL` (aucune réservation ne correspond).

> **Indice** : la jointure conditionnelle en DQL s'écrit :
> `->leftJoin('b.reservations', 'r', 'WITH', 'r.date = :date')`
> puis `->andWhere('r.id IS NULL')`

N'oubliez pas de charger la salle en même temps (`addSelect` ou `join`) pour éviter des requêtes N+1 dans le template.

---

### Étape 4 — Le template de résultats

Créez `templates/reservation/index.html.twig`.

Ce template doit afficher :

1. Le formulaire de recherche en haut de page
2. Si une date a été soumise et qu'il y a des résultats : les bureaux disponibles, **groupés par salle**

Pour grouper par salle dans Twig, vous pouvez soit :
- Pré-grouper les données dans le contrôleur (avec un tableau PHP indexé par `salle.id`)
- Utiliser le filtre Twig `group_by` si disponible

Pour chaque bureau disponible, affichez son code, sa caractéristique, et ajoutez un bouton ou lien "Réserver" (qui pointera vers la route de réservation créée à la partie 2).

> **Question** : que doit-on afficher si aucun bureau n'est disponible pour la date choisie ? Gérez ce cas dans le template.

---

## Partie 2 — Réserver un bureau

### Étape 5 — L'action de réservation

Ajoutez une route dans `ReservationController` :

```
POST /reservation/reserver/{bureauId}/{date}
```

Nommez-la `app_reservation_reserver`. Le paramètre `date` sera une chaîne au format `Y-m-d`.

Dans cette action :

1. Récupérez le bureau via le `BureauRepository` (ou par injection du `Bureau` directement si vous gérez la conversion du paramètre)
2. Convertissez la date reçue en `\DateTimeImmutable`
3. Récupérez l'utilisateur connecté via `$this->getUser()`

---

### Étape 6 — Vérification des contraintes métier

Avant de persister la réservation, vérifiez **les deux règles de gestion** définies dans le cahier des charges :

**RG 3a** — Un bureau ne peut être réservé qu'une seule fois par date.

**RG 3b** — Un salarié ne peut réserver qu'un seul bureau par date.

Pour chaque règle, utilisez `ReservationRepository::findOneBy()` avec les bons critères. Si une contrainte est violée, redirigez l'utilisateur avec un message flash d'erreur.

> **Rappel** : les messages flash s'affichent avec `$this->addFlash('danger', '...')` dans le contrôleur et `app.flashes('danger')` dans le template.

> **Note** : la base de données dispose déjà de contraintes d'unicité (`uniq_bureau_date` et `uniq_user_date`). Les vérifications en PHP sont une sécurité supplémentaire pour afficher un message lisible à l'utilisateur au lieu d'une exception Doctrine.

---

### Étape 7 — Persistance et redirection

Si les vérifications passent :

1. Créez une nouvelle instance de `Reservation`
2. Affectez le bureau, l'utilisateur connecté et la date
3. La `dateCreation` est déjà initialisée automatiquement dans le constructeur de l'entité — vérifiez-le
4. Persistez et flushez via l'`EntityManagerInterface`
5. Redirigez vers la page "mes réservations" avec un message flash de succès

---

## Partie 3 — Mes réservations

### Étape 8 — L'action "mes réservations"

Ajoutez une route `GET /reservation/mes-reservations` nommée `app_reservation_mes_reservations`.

Cette page est personnelle : elle affiche uniquement les réservations de l'utilisateur **actuellement connecté**, pour les dates **à partir d'aujourd'hui**, triées par date croissante.

Ajoutez dans `ReservationRepository` une méthode :

```
findAVenirPourUser(User $user): array
```

La requête doit filtrer sur `r.user = :user` et `r.date >= :today`, triée par `r.date ASC`.

---

### Étape 9 — Le template "mes réservations"

Créez `templates/reservation/mes_reservations.html.twig`.

Pour chaque réservation, affichez :
- La date (utilisez le filtre Twig `|date('d/m/Y')`)
- Le code et la caractéristique du bureau
- Le nom de la salle
- Un bouton "Annuler" (partie suivante)

Gérez le cas où l'utilisateur n'a aucune réservation à venir.

---

### Étape 10 — Annuler une réservation

Ajoutez une route `POST /reservation/{id}/annuler` nommée `app_reservation_annuler`.

Avant de supprimer, vérifiez que la réservation appartient bien à l'utilisateur connecté. Si ce n'est pas le cas, refusez l'action (vous pouvez utiliser `throw $this->createAccessDeniedException()`).

Dans le template, le bouton d'annulation doit être un formulaire `POST` avec un token CSRF pour protéger l'action. Inspirez-vous des `_delete_form.html.twig` déjà présents dans le projet.

> **Question** : faut-il autoriser l'annulation d'une réservation passée ? Comment l'empêcher ?

---

## Partie 4 — Réservations d'une salle

### Étape 11 — La page de réservations d'une salle

Dans `SalleController`, ajoutez une action sur la route `GET /salle/{id}/reservations` nommée `app_salle_reservations`.

Cette page est accessible à tous les utilisateurs connectés (pas seulement les admins) car c'est une vue de consultation.

---

### Étape 12 — La requête dans le repository

Dans `ReservationRepository`, ajoutez une méthode :

```
findBySalleSortedByDate(Salle $salle): array
```

La requête doit :
- Joindre `Reservation` → `Bureau` → `Salle`
- Filtrer sur la salle passée en paramètre
- Trier par `r.date ASC`

---

### Étape 13 — Le template

Créez `templates/salle/reservations.html.twig`.

Affichez un tableau avec pour chaque réservation : la date, le bureau (code + caractéristique), et le nom du salarié (prénom + nom ou email si non renseigné).

Ajoutez un lien vers cette page depuis `templates/salle/show.html.twig`.

---

## Étape finale — Navigation

Ajoutez un lien **"Mes réservations"** dans la navbar (`templates/base.html.twig`), visible uniquement pour les utilisateurs connectés.

Ajoutez également un lien **"Réserver un bureau"** pointant vers `app_reservation_index`.

---

## Récapitulatif des fichiers à créer ou modifier

| Action | Fichier |
|---|---|
| Créer | `src/Form/RechercheDisponibiliteType.php` |
| Créer | `src/Controller/ReservationController.php` |
| Modifier | `src/Repository/BureauRepository.php` |
| Modifier | `src/Repository/ReservationRepository.php` |
| Créer | `templates/reservation/index.html.twig` |
| Créer | `templates/reservation/mes_reservations.html.twig` |
| Modifier | `src/Controller/SalleController.php` |
| Modifier | `src/Repository/ReservationRepository.php` |
| Créer | `templates/salle/reservations.html.twig` |
| Modifier | `templates/salle/show.html.twig` |
| Modifier | `templates/base.html.twig` |

---

## Pour aller plus loin (optionnel)

- **Pagination** : si une salle a beaucoup de réservations, paginez les résultats avec le composant `knplabs/knp-paginator-bundle`
- **Filtre par date** : sur la page de réservations d'une salle, ajoutez un filtre pour n'afficher que les réservations futures
- **Administration des réservations** : créez un CRUD complet pour `Reservation` accessible aux admins uniquement, pour visualiser et supprimer n'importe quelle réservation
