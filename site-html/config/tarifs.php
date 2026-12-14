<?php
/**
 * Grille tarifaire Pertec
 * Deux modes au choix :
 *  - location : abonnement mensuel, engagement 24 mois, puis même tarif sans engagement
 *  - achat : paiement unique + maintenance obligatoire 12 mois minimum
 */

return [
    // Formules principales
    'formule' => [
        'label' => 'Quelle formule ?',
        'type' => 'radio',
        'default' => 'vitrine',
        'engagement' => 24, // mois (location)
        'options' => [
            'vitrine' => [
                'label' => 'Site Vitrine',
                'description' => 'Jusqu\'à 5 pages. L\'essentiel pour présenter votre activité et être trouvé sur Google.',
                'mensuel' => 59,
                'achat' => 1290,
                'pages' => 5,
                'badge' => null,
            ],
            'pro' => [
                'label' => 'Site Pro',
                'description' => 'Jusqu\'à 10 pages. Une page par prestation, textes rédigés pour Google, formulaire de devis détaillé.',
                'mensuel' => 99,
                'achat' => 2090,
                'pages' => 10,
                'badge' => null,
            ],
            'complet' => [
                'label' => 'Site Complet',
                'description' => 'Jusqu\'à 15 pages. Tout le Pro, plus zones d\'intervention, recrutement, avis Google et FAQ.',
                'mensuel' => 139,
                'achat' => 2890,
                'pages' => 15,
                'badge' => 'Recommandé',
            ],
            'ecommerce' => [
                'label' => 'E-commerce',
                'description' => 'Boutique en ligne avec paiement sécurisé et gestion des stocks.',
                'mensuel' => 249,
                'achat' => 4990,
                'pages' => 15,
                'badge' => null,
            ],
        ],
    ],

    // Comparatif des fonctionnalités par formule
    'comparatif' => [
        'Pages' => [
            'vitrine' => 'Jusqu\'à 5',
            'pro' => 'Jusqu\'à 10',
            'complet' => 'Jusqu\'à 15',
            'ecommerce' => 'Jusqu\'à 15 + boutique',
        ],
        'Design sur-mesure responsive' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Domaine + hébergement' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Certificat SSL (HTTPS)' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Conformité RGPD' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Formulaire de contact' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Statistiques de visite' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Galerie photos' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Référencement Google' => [
            'vitrine' => 'Base',
            'pro' => 'Optimisé',
            'complet' => 'Optimisé',
            'ecommerce' => 'Optimisé',
        ],
        'Une page par prestation' => ['vitrine' => false, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Textes rédigés et optimisés SEO' => ['vitrine' => false, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Formulaire de devis détaillé' => ['vitrine' => false, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Pages zones d\'intervention' => [
            'vitrine' => false,
            'pro' => false,
            'complet' => '5 villes',
            'ecommerce' => '5 villes',
        ],
        'Page recrutement + dépôt de CV' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => true],
        'Avis Google + FAQ' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => true],
        'Bouton d\'appel fixe sur mobile' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => true],
        'Blog / Actualités' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => true],
        'Réservation en ligne' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => false],
        'Paiement en ligne' => ['vitrine' => false, 'pro' => false, 'complet' => false, 'ecommerce' => true],
        'Gestion produits / stocks' => ['vitrine' => false, 'pro' => false, 'complet' => false, 'ecommerce' => true],
        'Modifications (location)' => [
            'vitrine' => 'Illimitées',
            'pro' => 'Illimitées',
            'complet' => 'Illimitées',
            'ecommerce' => 'Illimitées',
        ],
    ],

    // Options pour monter en gamme : les briques de la formule du dessus,
    // vendues une par une (toutes ensemble, elles coûtent plus cher que la formule du dessus)
    'options_montee' => [
        'label' => 'Options pour le Site Vitrine et le Site Pro',
        'groupes' => [
            'vitrine' => [
                'label' => 'Pour le Site Vitrine',
                'vers' => 'pro',
                'options' => [
                    'pages5' => ['label' => '+5 pages', 'description' => 'Passe de 5 à 10 pages.', 'mensuel' => 19, 'achat' => 390],
                    'redaction' => ['label' => 'Rédaction optimisée SEO', 'description' => 'Textes écrits pour Google, pas seulement relus.', 'mensuel' => 25, 'achat' => 490],
                    'devis' => ['label' => 'Formulaire de devis détaillé', 'description' => 'Questions adaptées à votre métier.', 'mensuel' => 9, 'achat' => 190],
                ],
            ],
            'pro' => [
                'label' => 'Pour le Site Pro',
                'vers' => 'complet',
                'options' => [
                    'pages5' => ['label' => '+5 pages', 'description' => 'Passe de 10 à 15 pages.', 'mensuel' => 19, 'achat' => 390],
                    'zones' => ['label' => 'Zones d\'intervention', 'description' => '5 pages villes.', 'mensuel' => 19, 'achat' => 390],
                    'recrutement' => ['label' => 'Page recrutement + dépôt de CV', 'description' => 'Formulaire de candidature avec CV.', 'mensuel' => 12, 'achat' => 240],
                    'avis' => ['label' => 'Avis Google + FAQ', 'description' => 'Vos avis clients et les réponses aux questions fréquentes.', 'mensuel' => 9, 'achat' => 190],
                ],
            ],
        ],
    ],

    // Options récurrentes (par mois, dans les deux modes)
    'options_recurrentes' => [
        'label' => 'Options mensuelles',
        'options' => [
            'seo' => [
                'label' => 'SEO renforcé',
                'description' => 'Optimisation avancée, suivi de positions, rapport mensuel.',
                'mensuel' => 39,
                'pour' => 'Marchés concurrentiels (plombier, avocat, sécurité...)',
            ],
            'articles' => [
                'label' => 'Article mensuel',
                'description' => 'Un article ou guide rédigé et optimisé SEO chaque mois.',
                'mensuel' => 39,
                'pour' => 'Ceux qui veulent gagner des visites sur Google mois après mois',
            ],
            'reseaux' => [
                'label' => 'Gestion réseaux sociaux',
                'description' => 'Création de contenu et publication sur vos réseaux.',
                'mensuel' => 79,
                'pour' => 'Ceux qui veulent tout déléguer',
            ],
        ],
    ],

    // Options pour aller au-delà du Site Complet (toutes formules)
    'options_plus' => [
        'label' => 'Pour aller plus loin',
        'options' => [
            'villes' => [
                'label' => 'Pack 10 pages villes',
                'description' => '10 pages zones d\'intervention supplémentaires.',
                'mensuel' => 29,
                'achat' => 590,
            ],
            'agence' => [
                'label' => 'Agence supplémentaire',
                'description' => 'Page agence dédiée avec adresse, zone et avis.',
                'mensuel' => 15,
                'achat' => 290,
            ],
            'simulateur' => [
                'label' => 'Simulateur ou estimateur',
                'description' => 'Estimation de budget, d\'effectifs ou de délais en ligne.',
                'mensuel' => 15,
                'achat' => 290,
            ],
            'multilingue' => [
                'label' => 'Site multilingue',
                'description' => 'Votre site traduit en anglais ou autre langue.',
                'mensuel' => 20,
                'achat' => 390,
            ],
        ],
    ],

    // Options uniques (paiement one-shot, dans les deux modes)
    'options_uniques' => [
        'label' => 'Prestations ponctuelles',
        'options' => [
            'logo' => [
                'label' => 'Création de logo',
                'description' => 'Logo professionnel + déclinaisons web et print.',
                'prix' => 250,
            ],
            'shooting' => [
                'label' => 'Shooting photo',
                'description' => 'Photos professionnelles de votre activité (demi-journée).',
                'prix' => 350,
            ],
            'gmb' => [
                'label' => 'Fiche Google Business',
                'description' => 'Création et optimisation de votre fiche Google.',
                'prix' => 99,
            ],
        ],
    ],

    // Location : après l'engagement, l'abonnement continue au même tarif, sans engagement
    'location' => [
        'apres' => 'Après 24 mois, l\'abonnement continue au même tarif, sans engagement : résiliable avec un mois de préavis. En cas de résiliation, le site vous est transféré gratuitement.',
    ],

    // Achat : maintenance obligatoire
    'maintenance' => [
        'label' => 'Maintenance (mode achat)',
        'description' => 'Hébergement, nom de domaine, SSL, sauvegardes, mises à jour de sécurité, 2 h de modifications par mois.',
        'mensuel' => 49,
        'minimum' => 12, // mois
    ],

    // Ce qui est inclus dans toutes les formules (résumé)
    'inclus' => [
        'Nom de domaine (.fr ou .com)',
        'Hébergement géré par Pertec',
        'Certificat SSL (HTTPS)',
        'Design sur-mesure responsive',
        'Conformité RGPD',
        'Référencement Google',
        'Formulaire de contact',
        'Statistiques de visite',
        'Mises à jour et sauvegardes',
        'Support par email',
        'Site transférable',
    ],

    // Configuration
    'config' => [
        'contact_email' => 'contact@pertec.fr',
        'contact_tel' => '',
        'tva_mention' => 'Prix HT / TVA non applicable, art. 293 B du CGI',
    ],
];
