-- Bail signé : informations du bien, du locataire et du bailleur telles qu'elles
-- figuraient au contrat lors de la signature (JSON). Modifier ensuite la fiche du
-- bien ou les Paramètres ne change plus le bail signé ni la validité des signatures.
ALTER TABLE leases ADD COLUMN contract_snapshot MEDIUMTEXT NULL
