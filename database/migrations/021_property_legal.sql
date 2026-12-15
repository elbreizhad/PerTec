-- Configurateur de bien : informations obligatoires du bail d'habitation
-- (décret n° 2015-587 du 29 mai 2015, bail type ; loi « Climat et résilience »
-- n° 2021-1104 pour la performance énergétique ; encadrement des loyers).
ALTER TABLE properties
    ADD COLUMN floor               VARCHAR(80)   NULL,
    ADD COLUMN habitat_type        VARCHAR(20)   NULL,
    ADD COLUMN legal_regime        VARCHAR(20)   NULL,
    ADD COLUMN construction_period VARCHAR(20)   NULL,
    ADD COLUMN other_parts         VARCHAR(255)  NULL,
    ADD COLUMN equipment           VARCHAR(500)  NULL,
    ADD COLUMN private_annexes     VARCHAR(255)  NULL,
    ADD COLUMN common_areas        VARCHAR(255)  NULL,
    ADD COLUMN tic_access          VARCHAR(255)  NULL,
    ADD COLUMN heating_mode        VARCHAR(20)   NULL,
    ADD COLUMN heating_energy      VARCHAR(20)   NULL,
    ADD COLUMN hot_water_mode      VARCHAR(20)   NULL,
    ADD COLUMN hot_water_energy    VARCHAR(20)   NULL,
    ADD COLUMN dpe_class           CHAR(1)       NULL,
    ADD COLUMN ges_class           CHAR(1)       NULL,
    ADD COLUMN energy_cost_min     INT UNSIGNED  NULL,
    ADD COLUMN energy_cost_max     INT UNSIGNED  NULL,
    ADD COLUMN energy_cost_year    SMALLINT      NULL,
    ADD COLUMN rent_control        TINYINT(1)    NULL,
    ADD COLUMN rent_reference      DECIMAL(8,2)  NULL,
    ADD COLUMN rent_reference_max  DECIMAL(8,2)  NULL;

-- Version du modèle de contrat : les baux déjà signés gardent l'ancienne
-- désignation (leur empreinte de signature reste valable), les autres
-- reprennent les nouvelles mentions du logement.
ALTER TABLE leases ADD COLUMN contract_version TINYINT UNSIGNED NOT NULL DEFAULT 2;
UPDATE leases SET contract_version = 1
 WHERE id IN (SELECT lease_id FROM lease_signatures)
    OR id IN (SELECT lease_id FROM lease_signed_pdf)
