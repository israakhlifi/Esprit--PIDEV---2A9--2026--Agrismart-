-- Migration additive pour le module de suivi agricole de Beya.
-- Importer ce fichier APRES database/agrismart.sql.
USE agrismart;

CREATE TABLE IF NOT EXISTS culture (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parcelle_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    type_culture VARCHAR(80) NOT NULL,
    date_semis DATE NOT NULL,
    date_recolte_prevue DATE NULL,
    statut ENUM('planifiee','en_cours','terminee') NOT NULL DEFAULT 'planifiee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_culture_parcelle FOREIGN KEY (parcelle_id)
        REFERENCES parcelle(id) ON DELETE CASCADE,
    INDEX idx_culture_parcelle (parcelle_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS intervention (
    id INT AUTO_INCREMENT PRIMARY KEY,
    culture_id INT NOT NULL,
    type_intervention ENUM('irrigation','fertilisation','traitement','autre') NOT NULL,
    date_intervention DATE NOT NULL,
    description VARCHAR(500) NOT NULL,
    quantite DECIMAL(10,2) NULL,
    unite VARCHAR(30) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_intervention_culture FOREIGN KEY (culture_id)
        REFERENCES culture(id) ON DELETE CASCADE,
    INDEX idx_intervention_culture (culture_id)
) ENGINE=InnoDB;
