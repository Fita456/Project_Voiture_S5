-- Créer la base (optionnel, adapte le nom si besoin)
CREATE DATABASE IF NOT EXISTS garage
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE garage;

-- =========================
-- Table : utilisateurs
-- =========================
CREATE TABLE utilisateurs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    email           VARCHAR(255) NOT NULL UNIQUE,
    telephone       VARCHAR(20),
    mot_de_passe    VARCHAR(255) NOT NULL, -- à stocker haché (bcrypt, etc.)

    created_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : marques
-- =========================
CREATE TABLE marques (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,

    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : sources_energie
-- =========================
CREATE TABLE sources_energie (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,

    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : types_voiture
-- =========================
CREATE TABLE types_voiture (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,

    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : defauts
-- =========================
CREATE TABLE defauts (
    id                      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom                     VARCHAR(150) NOT NULL,  -- Nom défaut
    prix_moyen_reparation   DECIMAL(10,2) NULL,    -- ex : 150.00
    temps_reparation_heures DECIMAL(5,2) NULL,     -- ex : 3.50 = 3h30

    created_at              TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : etats_voiture
-- =========================
CREATE TABLE etats_voiture (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,

    created_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================
-- Table : voitures
-- =========================
CREATE TABLE voitures (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id      BIGINT UNSIGNED NOT NULL,  -- idProprio
    modele              VARCHAR(100) NOT NULL,
    marque_id           INT UNSIGNED NOT NULL,
    source_energie_id   INT UNSIGNED NOT NULL,
    matricule           VARCHAR(50) NOT NULL UNIQUE,
    type_id             INT UNSIGNED NOT NULL,

    created_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_voitures_utilisateur
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_voitures_marque
        FOREIGN KEY (marque_id) REFERENCES marques(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_voitures_source_energie
        FOREIGN KEY (source_energie_id) REFERENCES sources_energie(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_voitures_type
        FOREIGN KEY (type_id) REFERENCES types_voiture(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================
-- Table : problemes_voiture
-- =========================
CREATE TABLE problemes_voiture (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    voiture_id       BIGINT UNSIGNED NOT NULL,
    defaut_id        INT UNSIGNED NOT NULL,
    date_probleme    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    etat_voiture_id  INT UNSIGNED NOT NULL,

    created_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_problemes_voiture_voiture
        FOREIGN KEY (voiture_id) REFERENCES voitures(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_problemes_voiture_defaut
        FOREIGN KEY (defaut_id) REFERENCES defauts(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_problemes_voiture_etat
        FOREIGN KEY (etat_voiture_id) REFERENCES etats_voiture(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =========================
-- Table : paiements
-- =========================
CREATE TABLE paiements (
    id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    voiture_id     BIGINT UNSIGNED NOT NULL,      -- voiture payée
    montant        DECIMAL(10,2) NOT NULL,        -- ex : 150.00
    date_paiement  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    created_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_paiements_voiture
        FOREIGN KEY (voiture_id) REFERENCES voitures(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;