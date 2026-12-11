# Relations entre les classes (entités)

Document de référence décrivant les relations entre les entités du modèle,
telles qu'implémentées dans `src/Entity/` (conforme au diagramme de classes
`img/Conventio-Class-Diagram.png`).

## Vue d'ensemble (Mermaid)

```mermaid
classDiagram
    User <|-- Student
    User <|-- Professor

    InternshipSession "1" --> "0..*" Level
    InternshipSession "1" --> "1..*" InternshipDate
    InternshipSession "1" --> "0..*" Contract

    Level "1" --> "0..*" Student
    Level "1" --> "0..*" ProfessorLevel
    InternshipDate "0..*" --> "1" InternshipSession

    Professor "1" --> "0..*" ProfessorLevel
    ProfessorLevel "0..*" --> "1" Level

    Student "1" --> "0..*" Contract
    Tutor "1" --> "0..*" Contract
    Organisation "1" --> "0..*" Contract
    Contract "1" --> "0..*" ContractDate

    Organisation "1" --> "0..*" Tutor
```

## Héritage

### `User` (classe abstraite de fait)

`User` est la classe parente, mappée en **héritage de tables jointes**
(`JOINED`) avec une colonne discriminante `discriminator` :

- `Student` (discriminant `student`) : hérite de `User`, ajoute
  `personalEmail` et `level`.
- `Professor` (discriminant `professor`) : hérite de `User`, sans
  attribut propre ; sa relation aux niveaux passe par `ProfessorLevel`.

Concrètement, les tables `student` et `professor` partagent la clé
primaire de `user` (clé étrangère vers `user.id`).

## Relations d'association

### Autour de `InternshipSession`

Une session de stage correspond à une année scolaire (`schoolYear`) et
regroupe tout le reste du modèle :

| Relation | Cardinalités | Sens |
|---|---|---|
| `InternshipSession` → `Level` | 1 → 0..* | Chaque `Level` appartient à une session (`internshipSession`, nullable) |
| `InternshipSession` → `InternshipDate` | 1 → 1..* | Chaque `InternshipDate` (période de stage) est rattachée à une session |
| `InternshipSession` → `Contract` | 1 → 0..* | Chaque `Contract` peut être rattaché à une session (`internshipSession`, nullable) |

### Autour de `Level`

| Relation | Cardinalités | Sens |
|---|---|---|
| `Level` → `Student` | 1 → 0..* | Chaque `Student` appartient à un niveau (`level`, nullable) |
| `Level` → `ProfessorLevel` | 1 → 0..* | Table associative enrichie (orphanRemoval + cascade persist) |
| `Professor` → `ProfessorLevel` | 1 → 0..* | Chaque `ProfessorLevel` relie exactement 1 professeur et 1 niveau |

**`ProfessorLevel`** remplace l'ancienne relation ManyToMany
`Professor` ↔ `Level` : elle porte le flag `referent` (professeur
référent du niveau) et une contrainte d'unicité sur le couple
(`professor`, `level`). Pour récupérer les professeurs d'un niveau,
on traverse `Level::getProfessorLevels()`.

### Autour de `Contract`

Un `Contract` (contrat d'apprentissage/stage) est au centre des liens
métier :

| Relation | Cardinalités | Sens |
|---|---|---|
| `Contract` → `Student` | 1 → 0..* | L'apprenti concerné (obligatoire) |
| `Contract` → `Tutor` | 1 → 0..* | Le tuteur en entreprise (obligatoire) |
| `Contract` → `Organisation` | 1 → 0..* | L'entreprise d'accueil (obligatoire) |
| `Contract` → `ContractDate` | 1 → 0..* | Les périodes/dates du contrat (obligatoires) |
| `Contract` → `InternshipSession` | 1 → 0..* | La session de rattachement (nullable) |

### `Organisation` et `Tutor`

| Relation | Cardinalités | Sens |
|---|---|---|
| `Organisation` → `Tutor` | 1 → 0..* | Chaque `Tutor` appartient à une organisation (obligatoire) |
| `Organisation` → `Contract` | 1 → 0..* | Via `Contract::organisation` |

## Classes isolées

- **`Parameters`** : entité de configuration globale (emails de la
  proviseure/DDFPT, formats d'email). Aucune relation.
- **`ResetPasswordRequest`** : entité technique du bundle
  `symfonycasts/reset-password-bundle`, liée à `User` par le bundle.

## Conventions techniques

- Les collections côté « un » sont typées `Collection<int, T>` et
  initialisées dans le constructeur.
- Les méthodes `addX()`/`removeX()` maintiennent les deux côtés de la
  relation (bidirectionnalité) et sont idempotentes.
- `ProfessorLevel` et `InternshipDate` côté session utilisent
  `orphanRemoval: true` + `cascade: ['persist']` : retirer un élément
  de la collection le supprime de la base.
