# CovoitGo

CovoitGo est une application web de covoiturage conçue pour faciliter les déplacements entre les villes du Maroc, réduire les frais de transport et encourager la mobilité collaborative.

## Objectifs du projet

- Faciliter la mise en relation entre conducteurs et passagers.
- Simplifier la recherche et la réservation de trajets.
- Réduire les coûts de déplacement.
- Développer une application dynamique avec PHP et MySQLi.
- Mettre en pratique les concepts de conception UML et de gestion des bases de données relationnelles.

## Fonctionnalités

### Authentification
- Création de compte.
- Connexion et déconnexion.
- Gestion des sessions.
- Hachage des mots de passe.

### Gestion des trajets
- Publication de trajets.
- Recherche par ville de départ et d'arrivée.
- Consultation des trajets disponibles.
- Affichage des détails d'un trajet.
- Consultation de ses propres trajets.
- Modification et suppression de ses propres trajets.

### Gestion des réservations
- Réservation de places.
- Consultation de ses réservations.
- Consultation des réservations reçues.
- Confirmation et annulation des réservations.
- Calcul des places restantes.
- Vérification des places disponibles.
- Interdiction de réserver son propre trajet.

## Technologies utilisées

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Git](https://img.shields.io/badge/Git-F05032?style=for-the-badge&logo=git&logoColor=white)

## Base de données

| Table | Description |
|---|---|
| `users` | Gestion des utilisateurs |
| `trips` | Gestion des trajets |
| `reservations` | Gestion des réservations |
| `reviews` | Table conservée dans le schéma, non utilisée |

Les interactions entre PHP et MySQL sont réalisées avec MySQLi en programmation procédurale.

## Conception et modélisation

- Diagramme de cas d'utilisation UML.
- Diagramme entité-association (ERD).
- Modélisation de la base de données relationnelle.
- Relations entre les tables à l'aide de clés primaires et étrangères.

## Sécurité

- Hachage des mots de passe.
- Requêtes préparées MySQLi.
- Gestion des sessions PHP.
- Protection des pages privées.
- Contrôle des droits d'accès aux opérations de modification et de suppression.
- Vérification des droits de gestion des réservations.

## Compétences développées

- Développement Front-End et Back-End.
- Programmation PHP procédurale.
- Conception de bases de données relationnelles.
- Manipulation des requêtes SQL et des jointures.
- Opérations CRUD.
- Gestion de l'authentification et des sessions.
- Manipulation des formulaires GET et POST.
- Modélisation UML.
- Utilisation de Docker.
- Gestion de versions avec Git et GitHub.