-- Signatures revalidées par le bailleur (le contrat a changé de forme mais pas de
-- fond) : l'empreinte d'origine est conservée pour la preuve.
ALTER TABLE lease_signatures
    ADD COLUMN original_hash  CHAR(64) NULL,
    ADD COLUMN revalidated_at DATETIME NULL;

-- Bail signé hors de l'application (papier, autre outil) : date déclarée par le bailleur.
ALTER TABLE leases ADD COLUMN signed_offline_date DATE NULL
