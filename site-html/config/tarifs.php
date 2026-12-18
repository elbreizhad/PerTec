<?php
/**
 * Grille tarifaire Pertec
 * Deux modes au choix :
 *  - location : abonnement mensuel, engagement 24 mois, puis même tarif sans engagement
 *  - achat : paiement unique (acompte 30 %) + maintenance au choix, 12 mois minimum,
 *    avec ou sans hébergement chez Pertec
 * Ces valeurs alimentent tout le site, dont le devis en ligne (/devis).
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
                'description' => 'Jusqu\'à 6 pages. L\'essentiel pour présenter votre activité et être trouvé sur Google.',
                'mensuel' => 59,
                'achat' => 1190,
                'pages' => 6,
                'villes' => 0, // pages zones d'intervention incluses
                'badge' => null,
            ],
            'pro' => [
                'label' => 'Site Pro',
                'description' => 'Jusqu\'à 10 pages. Une page par prestation, textes rédigés pour Google, formulaire de devis détaillé.',
                'mensuel' => 99,
                'achat' => 2090,
                'pages' => 10,
                'villes' => 0,
                'badge' => null,
            ],
            'complet' => [
                'label' => 'Site Complet',
                'description' => 'Jusqu\'à 15 pages + 5 pages villes. Tout le Pro, plus recrutement, avis Google et FAQ.',
                'mensuel' => 139,
                'achat' => 2890,
                'pages' => 15,
                'villes' => 5,
                'badge' => 'Recommandé',
            ],
            'ecommerce' => [
                'label' => 'E-commerce',
                'description' => 'Jusqu\'à 15 pages + 5 pages villes, et la boutique en ligne avec paiement sécurisé et gestion des stocks.',
                'mensuel' => 249,
                'achat' => 4990,
                'pages' => 15,
                'villes' => 5,
                'badge' => null,
            ],
        ],
    ],

    // Comparatif des fonctionnalités par formule
    'comparatif' => [
        'Pages' => [
            'vitrine' => 'Jusqu\'à 6',
            'pro' => 'Jusqu\'à 10',
            'complet' => 'Jusqu\'à 15 + 5 pages villes',
            'ecommerce' => 'Jusqu\'à 15 + 5 pages villes + boutique',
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
        'Assistant IA qui répond 24 h/24' => [
            'vitrine' => 'Option',
            'pro' => 'Option',
            'complet' => true,
            'ecommerce' => true,
        ],
        'Réservation en ligne' => ['vitrine' => false, 'pro' => false, 'complet' => true, 'ecommerce' => false],
        'Paiement en ligne' => ['vitrine' => false, 'pro' => false, 'complet' => false, 'ecommerce' => true],
        'Gestion produits / stocks' => ['vitrine' => false, 'pro' => false, 'complet' => false, 'ecommerce' => true],
        'Note 100/100 sur PageSpeed (garantie)' => ['vitrine' => true, 'pro' => true, 'complet' => true, 'ecommerce' => true],
        'Modifications (location)' => [
            'vitrine' => 'Illimitées',
            'pro' => 'Illimitées',
            'complet' => 'Illimitées',
            'ecommerce' => 'Illimitées',
        ],
    ],

    // Garantie de performance, la même pour toutes les formules (affichée sur /referencement, /tarifs, l'accueil)
    'garantie_pagespeed' => [
        'label' => 'Garantie 100/100 PageSpeed',
        'court' => '100/100 sur PageSpeed Insights, garanti',
        'texte' => 'À la mise en ligne, les pages de votre site obtiennent 100 dans les quatre notes de PageSpeed Insights, l\'outil de mesure de Google (Performance, Accessibilité, Bonnes pratiques, SEO), sur mobile comme sur ordinateur. Si une note est en dessous, je corrige sans frais jusqu\'à y arriver.',
        'conditions' => [
            'Les outils extérieurs que vous demandez d\'ajouter (carte Google interactive, vidéo YouTube, module de réservation ou de paiement d\'un autre prestataire, outils publicitaires ou de suivi, discussion d\'un autre service) ne sont pas couverts : ils chargent leur propre code, que je ne contrôle pas. Je vous dis avant de les ajouter ce qu\'ils coûtent en vitesse.',
            'La note de performance peut varier de quelques points d\'une mesure à l\'autre selon le réseau de Google : on se base sur la mesure faite ensemble à la mise en ligne, refaite si besoin.',
            'La garantie porte sur les sites que je crée. Sur un site existant fait ailleurs (WordPress, Wix…), j\'améliore les notes et je vous montre l\'avant et l\'après, sans promettre 100.',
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
                    'pages5' => ['label' => '+4 pages', 'description' => 'Passe de 6 à 10 pages.', 'mensuel' => 19, 'achat' => 390],
                    'redaction' => ['label' => 'Rédaction optimisée pour Google', 'description' => 'Je rédige vos textes à partir d\'un échange, au lieu de relire les vôtres.', 'mensuel' => 25, 'achat' => 490],
                ],
            ],
            'pro' => [
                'label' => 'Pour le Site Pro',
                'vers' => 'complet',
                'options' => [
                    'pages5' => ['label' => '+5 pages', 'description' => 'Passe de 10 à 15 pages.', 'mensuel' => 19, 'achat' => 390],
                    'zones' => ['label' => 'Zones d\'intervention', 'description' => '5 pages villes, une par ville que vous couvrez (ex. « Plombier à Louviers »), avec un texte écrit pour chaque ville.', 'mensuel' => 19, 'achat' => 390, 'villes' => 5],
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
            // Mensuelle dans les deux modes (l'IA coûte à chaque conversation) ;
            // incluse dans les formules listées dans « inclus ». Sur le Site Pro,
            // 99 + 49 = 148 € : plus cher que le Site Complet (139 €) qui la contient.
            'assistant' => [
                'label' => 'Assistant IA 24 h/24',
                'description' => 'Un assistant sur votre site répond aux questions de vos visiteurs à toute heure, à partir de vos informations, et les oriente vers votre devis ou votre contact. Conversations consultables, sans réglage à faire.',
                'mensuel' => 49,
                'pour' => 'Ceux qui reçoivent des questions le soir et le week-end',
                'inclus' => ['complet', 'ecommerce'],
                'page' => '/assistant-ia',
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
                'description' => '10 pages de plus, une par ville que vous couvrez (ex. « Plombier à Louviers ») : texte écrit pour chaque ville, vos interventions sur place et lien vers vos prestations, pour ressortir quand on cherche votre métier dans ces villes.',
                'mensuel' => 29,
                'villes' => 10,
                'achat' => 590,
            ],
            'agence' => [
                'label' => 'Agence supplémentaire',
                'description' => 'Une page par agence ou implantation : adresse, horaires, carte, zone couverte, contact direct et avis de l\'agence.',
                'mensuel' => 15,
                'achat' => 290,
            ],
            // Clé « simulateur » conservée (sélections déjà enregistrées dans les devis)
            'simulateur' => [
                'label' => 'Devis en ligne automatique',
                'description' => 'Votre client compose sa demande, voit le prix et reçoit tout de suite un devis numéroté en PDF par e-mail ; vous êtes prévenu et le retrouvez dans votre espace. Comme celui de ce site.',
                'mensuel' => 29,
                'achat' => 590,
            ],
            'multilingue' => [
                'label' => 'Site multilingue',
                'description' => 'Le site dans une langue de plus (anglais ou autre) : pages, menus et formulaires traduits, sélecteur de langue et adresses dédiées pour Google.',
                'mensuel' => 20,
                'achat' => 390,
            ],
        ],
    ],

    // Pack Création : pour les entreprises récentes, des prestations ponctuelles offertes
    // (clés de options_uniques). Rien à avancer au démarrage en location.
    'pack_creation' => [
        'label' => 'Pack Création',
        'age_max_mois' => 12,
        'offerts' => ['logo', 'gmb'],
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

    // Achat : acompte à la commande, solde à la mise en ligne
    'achat' => [
        'acompte' => 30, // %
    ],

    // Achat : maintenance au choix, obligatoire la première année
    'maintenance' => [
        'label' => 'Maintenance (mode achat)',
        'description' => 'Hébergement, nom de domaine, HTTPS, sauvegardes et mises à jour de sécurité.',
        'mensuel' => 19, // prix de départ (Essentielle, hébergement compris)
        'minimum' => 12, // mois, puis sans engagement
        'heure' => 45, // € HT, modifications hors forfait
        'sans_hebergement' => 5, // € de moins par mois si le client garde son hébergeur et son domaine
        'niveaux' => [
            'essentielle' => [
                'label' => 'Essentielle',
                'description' => 'Hébergement, domaine, HTTPS, sauvegardes et mises à jour de sécurité. Modifications à la demande, 45 € de l\'heure.',
                'description_sans_hebergement' => 'Sur votre hébergement : mises à jour de sécurité, sauvegardes et alerte si le site tombe. Modifications à la demande, 45 € de l\'heure.',
                'mensuel' => 19,
                'ecommerce' => 29,
            ],
            'serenite' => [
                'label' => 'Sérénité',
                'description' => 'Tout l\'Essentielle, plus 1 h de modifications par mois et un point trimestriel sur vos visites.',
                'description_sans_hebergement' => 'Tout l\'Essentielle sur votre hébergement, plus 1 h de modifications par mois et un point trimestriel sur vos visites.',
                'mensuel' => 39,
                'ecommerce' => 59,
            ],
        ],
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
        // Affiché sous les formules (tarifs, devis, accueil) et dans les conditions du devis
        'pages_hors' => 'Mentions légales, politique de confidentialité et page contact ne comptent pas dans le nombre de pages.',
    ],
];
