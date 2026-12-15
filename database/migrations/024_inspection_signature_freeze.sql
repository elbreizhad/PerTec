-- État des lieux signé : informations du logement, du locataire et du bailleur figées
-- à la signature (JSON), et revalidation des signatures par le bailleur
-- (empreinte d'origine conservée pour la preuve).
ALTER TABLE inspections ADD COLUMN doc_snapshot MEDIUMTEXT NULL;
ALTER TABLE inspection_signatures
    ADD COLUMN original_hash  CHAR(64) NULL,
    ADD COLUMN revalidated_at DATETIME NULL
