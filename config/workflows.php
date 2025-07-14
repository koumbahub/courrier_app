<?php

return [
    'courrier_workflow' => [
        'type' => 'state_machine',
        'marking_store' => [
            'type' => 'single_state',
            'property' => 'statut'
        ],
        'supports' => [App\Models\Courrier::class],
        'initial_marking' => 'arrive',
        'places' => [
            'arrive' => [
                'title' => 'Arrivée',
                'metadata' => [
                    'title' => 'Arrivée',
                    'description' => 'Courrier reçu'
                ]
            ],
            'impute_division' => [
                'metadata' => [
                    'title' => 'Imputé division',
                    'description' => 'Courrier imputé à une division'
                ]
            ],
            'decharge_secretaire' => [
                'metadata' => [
                    'title' => 'Déchargé secrétaire',
                    'description' => 'Courrier déchargé par le secrétaire'
                ]
            ],
            'impute_agent' => [
                'metadata' => [
                    'title' => 'Imputé agent',
                    'description' => 'Courrier imputé à un agent'
                ]
            ],
            'en_cours' => [
                'metadata' => [
                    'title' => 'En cours',
                    'description' => 'Courrier en cours de traitement'
                ]
            ],
            'traite' => [
                'metadata' => [
                    'title' => 'Traité',
                    'description' => 'Courrier traité'
                ]
            ],
            'archive' => [
                'metadata' => [
                    'title' => 'Archivé',
                    'description' => 'Courrier archivé'
                ]
            ]
        ],
        'transitions' => [
            'imputer_division' => [
                'from' => ['arrive'],
                'to' => 'impute_division',
                'metadata' => [
                    'title' => 'Imputer à division',
                    'description' => 'Imputer le courrier à une division'
                ]
            ],
            'decharger_secretaire' => [
                'from' => ['impute_division'],
                'to' => 'decharge_secretaire',
                'metadata' => [
                    'title' => 'Décharger secrétaire',
                    'description' => 'Décharger le courrier par le secrétaire'
                ]
            ],
            'imputer_agent' => [
                'from' => ['decharge_secretaire'],
                'to' => 'impute_agent',
                'metadata' => [
                    'title' => 'Imputer à agent',
                    'description' => 'Imputer le courrier à un agent'
                ]
            ],
            'mettre_en_cours' => [
                'from' => ['impute_agent'],
                'to' => 'en_cours',
                'metadata' => [
                    'title' => 'Mettre en cours',
                    'description' => 'Mettre le courrier en cours de traitement'
                ]
            ],
            'traiter' => [
                'from' => ['en_cours'],
                'to' => 'traite',
                'metadata' => [
                    'title' => 'Traiter',
                    'description' => 'Marquer le courrier comme traité'
                ]
            ],
            'archiver' => [
                'from' => ['traite'],
                'to' => 'archive',
                'metadata' => [
                    'title' => 'Archiver',
                    'description' => 'Archiver le courrier'
                ]
            ],
            'retour_en_cours' => [
                'from' => ['traite'],
                'to' => 'en_cours',
                'metadata' => [
                    'title' => 'Remettre en cours',
                    'description' => 'Remettre le courrier en cours'
                ]
            ]
        ]
    ]
]; 