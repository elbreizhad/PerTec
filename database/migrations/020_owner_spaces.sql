-- Espaces propriétaires : d'autres bailleurs gèrent leur patrimoine sur la même
-- installation (adresse /p/{slug}), chacun avec ses propres tables (préfixe p{id}_).
CREATE TABLE IF NOT EXISTS owner_spaces (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug       VARCHAR(40)  NOT NULL,
    name       VARCHAR(150) NOT NULL,
    email      VARCHAR(180) NULL,
    active     TINYINT(1)   NOT NULL DEFAULT 1,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_owner_spaces_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
