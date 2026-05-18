# BureauPartage

Cette application
---

## Prérequis

- PHP 8.2+
- [Composer](https://getcomposer.org/)
- [Symfony CLI](https://symfony.com/download)
- MariaDB (installé localement)

---

## Cahier des Charges : Application "BureauPartage"
1. Présentation de l'organisation
   L'ESN "TechSolutions" dispose de plusieurs plateaux de bureaux en open-space. Avec la généralisation du télétravail hybride, elle souhaite mettre en place une application web interne permettant aux salariés de réserver leur poste de travail à l'avance afin d'assurer une place à chacun et d'optimiser l'occupation des locaux.
2. Périmètre du projet
   L'application doit permettre :
   La consultation de la disponibilité des postes de travail.
   La réservation d'un poste pour une journée donnée.
   La gestion administrative du parc (salles et bureaux).
3. Règles de Gestion (RG) – Coeur de la modélisation
   Vous devez impérativement respecter les règles suivantes pour concevoir un diagramme de classe et une base de données :
   RG 1 : Les locaux
   L'entreprise est découpée en Salles (ex: "Open Space Nord", "Zone Créative").
   Chaque salle a un nom unique et une capacité maximale.
   Chaque salle contient plusieurs Bureaux (postes de travail). Un bureau appartient à une seule salle.
   Un bureau est identifié par un code (ex: B101, B102) et possède une caractéristique (ex: "Double écran", "Près de la fenêtre", "Standard").
   RG 2 : Les utilisateurs (Salariés)
   Un Salarié est défini par son nom, son prénom, son email (unique) et son service (RH, Dev, Marketing).
   RG 3 : Les Réservations
   Une Réservation concerne un seul salarié et un seul bureau pour une date précise.
   Contrainte d'unicité temporelle : Un bureau ne peut être réservé qu'une seule fois pour une date donnée.
   Contrainte d'unicité salarié : Un salarié ne peut réserver qu'un seul bureau pour une date donnée.
   Une réservation est effectuée à une date de création précise.
4. Fonctionnalités attendues (Backlog)
   Niveau 1 : Consultation (Read)
   Afficher la liste des bureaux disponibles pour une date saisie par l'utilisateur.
   Afficher la liste des réservations à venir pour le salarié connecté.
   Niveau 2 : Gestion (Create / Delete)
   Réserver un bureau : l'utilisateur choisit une salle, puis un bureau libre, et valide.
   Annuler une réservation existante.
   Niveau 3 : Administration (Update / Admin)
   Ajouter un nouveau bureau dans une salle.
   Modifier les caractéristiques d'un bureau (ex: passer de "Standard" à "Double écran").

5. Conception: diagramme de classe UML
    Classes:
    - Salle
    - Bureau
    - User (Salarié)
    - Réservation
    Relations:
    - Salle 1..* Bureau (une salle contient plusieurs bureaux)
    - Bureau *..1 Salle (un bureau appartient à une seule salle)
    - User 1..* Réservation (un salarié peut faire plusieurs réservations)
    - Réservation *..1 User (une réservation concerne un seul salarié)
    - Bureau 1..* Réservation (un bureau peut être réservé plusieurs fois, mais pas pour la même date)
    - Réservation *..1 Bureau (une réservation concerne un seul bureau)

