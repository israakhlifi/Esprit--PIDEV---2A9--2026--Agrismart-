# Préparation validation — module de Beya

## Entités et jointures

- `culture` : une culture est affectée à une parcelle via `parcelle_id`.
- `intervention` : une intervention est affectée à une culture via `culture_id`.
- Relation principale du module : `culture (1) ---- (N) intervention`.
- La lecture des cultures utilise `culture INNER JOIN parcelle INNER JOIN exploitation`.
- La lecture des interventions utilise `intervention INNER JOIN culture INNER JOIN parcelle INNER JOIN exploitation`.

## Installation de la base

1. Démarrer Apache et MySQL dans XAMPP.
2. Ouvrir phpMyAdmin.
3. Importer d'abord `database/agrismart.sql`.
4. Importer ensuite `database/beya_suivi_agricole.sql` dans la base `agrismart`.

La migration est additive : elle crée uniquement les tables `culture` et `intervention` et ne supprime pas les tables déjà existantes.

## Accès

- Front Office : `frontoffice/index.php?page=cultures`
- Ajouter une culture : `frontoffice/index.php?page=culture-form`
- Interventions d'une culture : `frontoffice/index.php?page=interventions&culture=ID`
- Back Office : se connecter avec un compte administrateur puis ouvrir `backoffice/index.php?page=cultures` ou `?page=interventions`.

## Scénario de démonstration

1. Se connecter comme agriculteur (ex. `ahmed@agrismart.tn`, mot de passe `demo1234` si les données de démonstration sont importées).
2. Ouvrir **Mes cultures**, puis ajouter une culture sur une parcelle qui appartient à cet agriculteur.
3. Vérifier qu'elle apparaît dans la liste avec le nom de sa parcelle et de son exploitation (jointures).
4. Ouvrir **Interventions**, ajouter une irrigation avec date postérieure ou égale à la date de semis.
5. Modifier l'intervention, puis la supprimer.
6. Modifier la culture, puis la supprimer et vérifier que ses interventions sont supprimées par la contrainte `ON DELETE CASCADE`.
7. Se connecter au Back Office et montrer que l'administrateur peut consulter, ajouter, modifier et supprimer les cultures et interventions.

## Règles métiers à montrer

- Nom de culture : entre 2 et 100 caractères.
- Date de récolte prévue : si renseignée, elle doit être égale ou postérieure à la date de semis.
- Date d'intervention : valide et égale ou postérieure à la date de semis de la culture.
- Quantité d'une intervention : facultative ; si renseignée, elle doit être strictement positive.
- Une culture au statut `terminee` ne peut pas recevoir une nouvelle intervention.
- Un agriculteur ne peut consulter ou modifier que les cultures liées à ses propres exploitations.

## Validation des formulaires et sécurité

- Les attributs `data-rules` activent la validation JavaScript.
- Le contrôleur refait les validations côté PHP ; le JavaScript seul n'est jamais considéré comme une protection.
- Les requêtes SQL utilisent PDO et des paramètres préparés.
- Les formulaires POST contiennent le jeton CSRF.
- Les suppressions sont réalisées uniquement par POST.
