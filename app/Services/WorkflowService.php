<?php

namespace App\Services;

use App\Models\Courrier;

class WorkflowService
{
    /**
     * Définir les transitions possibles selon le statut actuel
     */
    private $transitions = [
        'arrive' => ['imputer_division'],
        'impute_division' => ['decharger_secretaire'],
        'decharge_secretaire' => ['imputer_agent'],
        'impute_agent' => ['mettre_en_cours'],
        'en_cours' => ['traiter'],
        'traite' => ['archiver', 'retour_en_cours'],
        'archive' => []
    ];

    /**
     * Obtenir les transitions disponibles pour un courrier
     */
    public function getEnabledTransitions(Courrier $courrier): array
    {
        $currentStatus = $courrier->statut;
        $availableTransitions = $this->transitions[$currentStatus] ?? [];
        
        $transitions = [];
        foreach ($availableTransitions as $transitionName) {
            $transitions[] = (object) [
                'name' => $transitionName,
                'title' => $this->getTransitionTitle($transitionName)
            ];
        }
        
        return $transitions;
    }

    /**
     * Vérifier si une transition peut être appliquée
     */
    public function can(Courrier $courrier, string $transition): bool
    {
        $currentStatus = $courrier->statut;
        $availableTransitions = $this->transitions[$currentStatus] ?? [];
        
        return in_array($transition, $availableTransitions);
    }

    /**
     * Appliquer une transition
     */
    public function apply(Courrier $courrier, string $transition): void
    {
        if (!$this->can($courrier, $transition)) {
            throw new \Exception("Transition '$transition' non autorisée pour le statut '{$courrier->statut}'");
        }

        $newStatus = $this->getNewStatus($courrier->statut, $transition);
        $courrier->statut = $newStatus;
    }

    /**
     * Obtenir le nouveau statut après une transition
     */
    private function getNewStatus(string $currentStatus, string $transition): string
    {
        $statusMap = [
            'imputer_division' => 'impute_division',
            'decharger_secretaire' => 'decharge_secretaire',
            'imputer_agent' => 'impute_agent',
            'mettre_en_cours' => 'en_cours',
            'traiter' => 'traite',
            'archiver' => 'archive',
            'retour_en_cours' => 'en_cours'
        ];

        return $statusMap[$transition] ?? $currentStatus;
    }

    /**
     * Obtenir le titre d'une transition
     */
    private function getTransitionTitle(string $transition): string
    {
        $titles = [
            'imputer_division' => 'Imputer à division',
            'decharger_secretaire' => 'Décharger secrétaire',
            'imputer_agent' => 'Imputer à agent',
            'mettre_en_cours' => 'Mettre en cours',
            'traiter' => 'Traiter',
            'archiver' => 'Archiver',
            'retour_en_cours' => 'Remettre en cours'
        ];

        return $titles[$transition] ?? $transition;
    }
} 