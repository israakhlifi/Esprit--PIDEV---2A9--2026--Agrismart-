# AgriSmart — Intégration complète

Projet intégré regroupant les 4 modules AgriSmart sous un seul front-office, en conservant le template et la page d'accueil d'**Israa**.

## Modules intégrés

| Module | Membre | Fonctionnalités |
|--------|--------|-----------------|
| **Auth / Exploitations / Parcelles / RDV / Conseils / Chatbot** | Israa | Base du projet : authentification, gestion des exploitations et parcelles, rendez-vous avec des experts, conseils personnalisés, chatbot IA |
| **Suivi agricole (Cultures & Interventions)** | Beya | CRUD cultures par parcelle, enregistrement des interventions (irrigation, fertilisation, traitement) |
| **Météo agricole** | Beya | Prévisions 7 jours via Open-Meteo, alertes et conseils d'irrigation selon la localisation des exploitations |
| **Communauté** | Yassine / Koussay | Partage de bonnes pratiques, réactions (utile/adopté), commentaires, signalements, modération IA |

## Structure

```
agrismart-integration/
├── frontoffice/
│   ├── index.php          ← Routeur unifié (toutes les pages)
│   ├── helpers.php        ← Helpers FO (isLoggedIn, navActive, constantes BASE_*)
│   ├── controllers/       ← Contrôleurs : Auth, Exploitation, Parcelle, RDV, Conseil,
│   │                          Chatbot, SuiviAgricole, Meteo, CommunauteController
│   ├── communaute/        ← Module communauté (Controllers, Models, uploads)
│   │   ├── Controller/
│   │   ├── Model/
│   │   ├── helpers_communaute.php  ← Bridge DB (réutilise Database::getConnexion())
│   │   └── uploads/publications/
│   ├── css/
│   │   ├── agrismart.css  ← Charte graphique
│   │   └── communaute.css ← Styles supplémentaires communauté
│   ├── img/               ← Images (logo, etc.)
│   ├── js/
│   └── views/
│       ├── includes/      ← head.php, navbar.php, footer.php, scripts.php, spinner.php
│       ├── communaute/    ← Vues communauté (template Bootstrap d'Israa)
│       └── *.php          ← Toutes les autres vues
├── backoffice/            ← Back-office Admin (Koussay)
├── config/
│   ├── config.php         ← Paramètres BDD (base de données "agrismart")
│   └── database.php       ← Singleton PDO
├── core/
│   ├── helpers.php
│   ├── security.php
│   └── MeteoService.php   ← Service météo Open-Meteo (Beya)
├── models/
│   ├── bootstrap.php      ← Charge tous les modèles
│   ├── Culture.php        ← Modèle Beya
│   ├── Intervention.php   ← Modèle Beya
│   └── *.php
└── database/
    └── agrismart.sql      ← Script SQL complet (toutes les tables)
```

## Installation

1. **Copier** ce dossier dans `c:/xampp/htdocs/integration/agrismart-integration/`
2. **Importer** `database/agrismart.sql` dans phpMyAdmin (créé la base `agrismart` avec toutes les tables)
3. **Vérifier** `config/config.php` (host, port, user, pass)
4. **Accéder** à : `http://localhost/agrismart-integration/frontoffice/index.php`

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Agriculteur | ahmed@agrismart.tn | demo1234 |
| Agriculteur | fatma@agrismart.tn | demo1234 |
| Administrateur | admin@agrismart.tn | Admin@1234 |

## Back-office

Accès : `http://localhost/agrismart-integration/backoffice/index.php`

Le back-office du module Communauté est à : `http://localhost/agrismart-integration/frontoffice/communaute/` (gestion publications, catégories, signalements).
