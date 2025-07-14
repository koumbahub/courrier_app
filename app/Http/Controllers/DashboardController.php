<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courrier;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Display dashboard with real statistics
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            // Log pour debug
            Log::info('Dashboard - Utilisateur connecté', [
                'user_id' => $user->id,
                'user_name' => $user->nom . ' ' . $user->prenom,
                'roles' => $user->roles->pluck('nom')->toArray()
            ]);
            
            $isManager = $this->isManager($user);
            
            Log::info('Dashboard - Détection du rôle', [
                'user_id' => $user->id,
                'is_manager' => $isManager
            ]);
            
            if ($isManager) {
                // Vue gestionnaire - statistiques globales
                Log::info('Dashboard - Chargement vue gestionnaire');
                return $this->getManagerDashboard();
            } else {
                // Vue agent - courriers personnels
                Log::info('Dashboard - Chargement vue agent');
                return $this->getAgentDashboard();
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du dashboard', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Fallback vers l'ancienne vue
            return $this->getFallbackDashboard();
        }
    }

    /**
     * Vérifier si l'utilisateur est un gestionnaire
     */
    private function isManager($user)
    {
        // Log pour debug
        Log::info('isManager - Vérification des rôles', [
            'user_id' => $user->id,
            'roles' => $user->roles->pluck('nom')->toArray()
        ]);
        
        // Vérifier via les rôles
        if ($user->roles->where('nom', 'gestionnaire')->count() > 0) {
            Log::info('isManager - Gestionnaire détecté via rôle');
            return true;
        }
        
        // Vérifier via les positions
        try {
            $activePositions = $user->getActivePositions();
            Log::info('isManager - Positions actives', [
                'user_id' => $user->id,
                'positions_count' => $activePositions->count()
            ]);
            
            foreach ($activePositions as $position) {
                Log::info('isManager - Vérification position', [
                    'position_id' => $position->id,
                    'position_nom' => $position->nom,
                    'permissions' => $position->permissions->pluck('nom')->toArray()
                ]);
                
                if ($position->hasPermission('gestion_courriers') || 
                    $position->hasPermission('supervision') ||
                    $position->hasPermission('administration')) {
                    Log::info('isManager - Gestionnaire détecté via position');
                    return true;
                }
            }
        } catch (\Exception $e) {
            Log::error('isManager - Erreur lors de la vérification des positions', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
        
        Log::info('isManager - Utilisateur détecté comme agent');
        return false;
    }

    /**
     * Dashboard pour les gestionnaires
     */
    private function getManagerDashboard()
    {
        // Statistiques générales
        $stats = $this->getGeneralStats();
        
        // Statistiques par statut
        $statuts = [
            'arrive' => Courrier::where('statut', 'arrive')->count(),
            'impute_division' => Courrier::where('statut', 'impute_division')->count(),
            'decharge_secretaire' => Courrier::where('statut', 'decharge_secretaire')->count(),
            'impute_agent' => Courrier::where('statut', 'impute_agent')->count(),
            'en_cours' => Courrier::where('statut', 'en_cours')->count(),
            'traite' => Courrier::where('statut', 'traite')->count(),
            'archive' => Courrier::where('statut', 'archive')->count(),
        ];
        
        // Statistiques par agent
        $agentStats = $this->getAgentStats();
        
        // Synthèse par service
        $synthese = $this->getServiceStats();
        
        // Divisions/Services avec leurs statistiques
        $divisions = $this->getDivisionStats();
        
        // Courriers récents
        $recentCourriers = $this->getRecentCourriers();
        
        // Graphiques pour les 30 derniers jours
        $chartData = $this->getChartData();
        
        // Agent ayant traité le plus de courriers
        $topAgent = \App\Models\User::select('users.*')
            ->join('courriers', 'users.id', '=', 'courriers.id_agent')
            ->where('courriers.statut', 'traite')
            ->groupBy('users.id')
            ->orderByRaw('COUNT(courriers.id) DESC')
            ->addSelect(DB::raw('COUNT(courriers.id) as total'))
            ->first();
        
        // Log de l'activité
        Log::info('Dashboard gestionnaire consulté', [
            'user_id' => Auth::id()
        ]);
        
        return view('dashboard.manager', compact(
            'stats', 
            'statuts',
            'agentStats',
            'synthese', 
            'divisions', 
            'recentCourriers',
            'chartData',
            'topAgent'
        ));
    }

    /**
     * Dashboard de fallback (ancienne vue)
     */
    private function getFallbackDashboard()
    {
        Log::info('Dashboard - Utilisation du fallback');
        
        // Statistiques générales
        $stats = $this->getGeneralStats();
        
        // Statistiques par statut pour le tableau récapitulatif
        $statuts = [
            'arrive' => Courrier::where('statut', 'arrive')->count(),
            'impute_division' => Courrier::where('statut', 'impute_division')->count(),
            'decharge_secretaire' => Courrier::where('statut', 'decharge_secretaire')->count(),
            'impute_agent' => Courrier::where('statut', 'impute_agent')->count(),
            'en_cours' => Courrier::where('statut', 'en_cours')->count(),
            'traite' => Courrier::where('statut', 'traite')->count(),
            'archive' => Courrier::where('statut', 'archive')->count(),
        ];
        
        // Synthèse par service
        $synthese = $this->getServiceStats();
        
        // Divisions/Services avec leurs statistiques
        $divisions = $this->getDivisionStats();
        
        // Courriers récents
        $recentCourriers = $this->getRecentCourriers();
        
        // Graphiques pour les 30 derniers jours
        $chartData = $this->getChartData();
        
        // Agent ayant traité le plus de courriers
        $topAgent = \App\Models\User::select('users.*')
            ->join('courriers', 'users.id', '=', 'courriers.id_agent')
            ->where('courriers.statut', 'traite')
            ->groupBy('users.id')
            ->orderByRaw('COUNT(courriers.id) DESC')
            ->addSelect(DB::raw('COUNT(courriers.id) as total'))
            ->first();
        
        return view('dashboard.index', compact(
            'stats', 
            'statuts',
            'synthese', 
            'divisions', 
            'recentCourriers',
            'chartData',
            'topAgent'
        ));
    }

    /**
     * Dashboard pour les agents
     */
    private function getAgentDashboard()
    {
        $user = Auth::user();
        
        // Courriers de l'agent
        $myCourriers = $this->getMyCourriers($user);
        
        // Statistiques personnelles
        $personalStats = $this->getPersonalStats($user);
        
        // Courriers récents de l'agent
        $recentMyCourriers = Courrier::where('id_agent', $user->id)
            ->with(['service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Log de l'activité
        Log::info('Dashboard agent consulté', [
            'user_id' => Auth::id()
        ]);
        
        return view('dashboard.agent', compact(
            'myCourriers',
            'personalStats',
            'recentMyCourriers'
        ));
    }

    /**
     * Get general statistics
     */
    private function getGeneralStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        return [
            'total_courriers' => Courrier::count(),
            'courriers_aujourd_hui' => Courrier::whereDate('created_at', $today)->count(),
            'courriers_ce_mois' => Courrier::where('created_at', '>=', $thisMonth)->count(),
            'en_attente' => Courrier::whereIn('statut', ['arrive', 'impute_division', 'decharge_secretaire'])->count(),
            'en_cours' => Courrier::where('statut', 'en_cours')->count(),
            'traites' => Courrier::where('statut', 'traite')->count(),
            'archives' => Courrier::where('statut', 'archive')->count(),
            'en_retard' => $this->getCourriersEnRetard(),
            'taux_traitement' => $this->getTauxTraitement(),
            'temps_moyen_traitement' => $this->getTempsMoyenTraitement(),
        ];
    }

    /**
     * Get service statistics
     */
    private function getServiceStats()
    {
        return Service::withCount(['courriers' => function($query) {
            $query->where('created_at', '>=', Carbon::now()->subDays(30));
        }])
        ->withCount(['courriers as courriers_traites' => function($query) {
            $query->where('statut', 'traite');
        }])
        ->get()
        ->map(function($service) {
            $service->taux_traitement = $service->courriers > 0 
                ? round(($service->courriers_traites / $service->courriers) * 100, 2)
                : 0;
            return $service;
        });
    }

    /**
     * Get division statistics
     */
    private function getDivisionStats()
    {
        return Service::with(['courriers' => function($query) {
            $query->where('created_at', '>=', Carbon::now()->subDays(7));
        }])
        ->withCount(['courriers as total_courriers'])
        ->withCount(['courriers as courriers_en_attente' => function($query) {
            $query->whereIn('statut', ['arrive', 'impute_division', 'decharge_secretaire']);
        }])
        ->withCount(['courriers as courriers_en_cours' => function($query) {
            $query->where('statut', 'en_cours');
        }])
        ->withCount(['courriers as courriers_traites' => function($query) {
            $query->where('statut', 'traite');
        }])
        ->get();
    }

    /**
     * Get recent courriers
     */
    private function getRecentCourriers()
    {
        return Courrier::with(['agent', 'service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get chart data for the last 30 days
     */
    private function getChartData()
    {
        $days = collect();
        $courriersArrive = collect();
        $courriersTraites = collect();
        
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days->push($date->format('d/m'));
            
            $courriersArrive->push(
                Courrier::whereDate('created_at', $date)->count()
            );
            
            $courriersTraites->push(
                Courrier::whereDate('updated_at', $date)
                    ->where('statut', 'traite')
                    ->count()
            );
        }
        
        return [
            'labels' => $days->toArray(),
            'courriers_arrive' => $courriersArrive->toArray(),
            'courriers_traites' => $courriersTraites->toArray(),
        ];
    }

    /**
     * Get courriers en retard (plus de 7 jours sans traitement)
     */
    private function getCourriersEnRetard()
    {
        $seuilRetard = Carbon::now()->subDays(7);
        
        return Courrier::where('created_at', '<', $seuilRetard)
            ->whereNotIn('statut', ['traite', 'archive'])
            ->count();
    }

    /**
     * Get taux de traitement (courriers traités / total)
     */
    private function getTauxTraitement()
    {
        $total = Courrier::count();
        $traites = Courrier::where('statut', 'traite')->count();
        
        return $total > 0 ? round(($traites / $total) * 100, 2) : 0;
    }

    /**
     * Get temps moyen de traitement
     */
    private function getTempsMoyenTraitement()
    {
        $courriersTraites = Courrier::where('statut', 'traite')
            ->whereNotNull('date_traitement')
            ->get();
        
        if ($courriersTraites->isEmpty()) {
            return 0;
        }
        
        $totalJours = $courriersTraites->sum(function($courrier) {
            $dateCreation = Carbon::parse($courrier->created_at);
            $dateTraitement = Carbon::parse($courrier->date_traitement);
            return $dateCreation->diffInDays($dateTraitement);
        });
        
        return round($totalJours / $courriersTraites->count(), 1);
    }

    /**
     * Get courriers by status for chart
     */
    public function getCourriersByStatus()
    {
        try {
            $stats = [
                'arrive' => Courrier::where('statut', 'arrive')->count(),
                'impute_division' => Courrier::where('statut', 'impute_division')->count(),
                'decharge_secretaire' => Courrier::where('statut', 'decharge_secretaire')->count(),
                'impute_agent' => Courrier::where('statut', 'impute_agent')->count(),
                'en_cours' => Courrier::where('statut', 'en_cours')->count(),
                'traite' => Courrier::where('statut', 'traite')->count(),
                'archive' => Courrier::where('statut', 'archive')->count(),
            ];
            
            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques par statut', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des données'], 500);
        }
    }

    /**
     * Get courriers by service for chart
     */
    public function getCourriersByService()
    {
        try {
            $stats = Service::withCount('courriers')
                ->get()
                ->map(function($service) {
                    return [
                        'service' => $service->nom,
                        'count' => $service->courriers_count
                    ];
                });
            
            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques par service', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des données'], 500);
        }
    }

    /**
     * Get courriers by type for chart
     */
    public function getCourriersByType()
    {
        try {
            $stats = [
                'arrive' => Courrier::where('type', 'arrive')->count(),
                'depart' => Courrier::where('type', 'depart')->count(),
            ];
            
            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques par type', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des données'], 500);
        }
    }

    /**
     * Obtenir les statistiques par agent (pour les gestionnaires)
     */
    private function getAgentStats()
    {
        return User::select('users.*')
            ->join('courriers', 'users.id', '=', 'courriers.id_agent')
            ->groupBy('users.id')
            ->addSelect(DB::raw('COUNT(courriers.id) as total_courriers'))
            ->addSelect(DB::raw('SUM(CASE WHEN courriers.statut = "traite" THEN 1 ELSE 0 END) as courriers_traites'))
            ->addSelect(DB::raw('SUM(CASE WHEN courriers.statut = "en_cours" THEN 1 ELSE 0 END) as courriers_en_cours'))
            ->addSelect(DB::raw('SUM(CASE WHEN courriers.statut = "impute_agent" THEN 1 ELSE 0 END) as courriers_assignes'))
            ->addSelect(DB::raw('SUM(CASE WHEN courriers.statut IN ("arrive", "impute_division", "decharge_secretaire") THEN 1 ELSE 0 END) as courriers_en_attente'))
            ->orderBy('total_courriers', 'desc')
            ->get()
            ->map(function($agent) {
                $agent->taux_traitement = $agent->total_courriers > 0 
                    ? round(($agent->courriers_traites / $agent->total_courriers) * 100, 2)
                    : 0;
                return $agent;
            });
    }

    /**
     * Obtenir les courriers de l'agent connecté
     */
    private function getMyCourriers($user)
    {
        return [
            'total' => Courrier::where('id_agent', $user->id)->count(),
            'traites' => Courrier::where('id_agent', $user->id)->where('statut', 'traite')->count(),
            'en_cours' => Courrier::where('id_agent', $user->id)->where('statut', 'en_cours')->count(),
            'assignes' => Courrier::where('id_agent', $user->id)->where('statut', 'impute_agent')->count(),
            'en_attente' => Courrier::where('id_agent', $user->id)
                ->whereIn('statut', ['arrive', 'impute_division', 'decharge_secretaire'])
                ->count(),
            'en_retard' => $this->getMyCourriersEnRetard($user),
        ];
    }

    /**
     * Obtenir les courriers en retard de l'agent
     */
    private function getMyCourriersEnRetard($user)
    {
        $seuilRetard = Carbon::now()->subDays(7);
        
        return Courrier::where('id_agent', $user->id)
            ->where('created_at', '<', $seuilRetard)
            ->whereNotIn('statut', ['traite', 'archive'])
            ->count();
    }

    /**
     * Obtenir les statistiques personnelles de l'agent
     */
    private function getPersonalStats($user)
    {
        $totalCourriers = Courrier::where('id_agent', $user->id)->count();
        $courriersTraites = Courrier::where('id_agent', $user->id)->where('statut', 'traite')->count();
        
        return [
            'total_courriers' => $totalCourriers,
            'courriers_traites' => $courriersTraites,
            'taux_traitement' => $totalCourriers > 0 ? round(($courriersTraites / $totalCourriers) * 100, 2) : 0,
            'temps_moyen_traitement' => $this->getTempsMoyenTraitementAgent($user),
            'courriers_ce_mois' => Courrier::where('id_agent', $user->id)
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->count(),
            'courriers_aujourd_hui' => Courrier::where('id_agent', $user->id)
                ->whereDate('created_at', Carbon::today())
                ->count(),
        ];
    }

    /**
     * Obtenir le temps moyen de traitement pour un agent
     */
    private function getTempsMoyenTraitementAgent($user)
    {
        $courriersTraites = Courrier::where('id_agent', $user->id)
            ->where('statut', 'traite')
            ->whereNotNull('date_traitement')
            ->get();
        
        if ($courriersTraites->isEmpty()) {
            return 0;
        }
        
        $totalJours = $courriersTraites->sum(function($courrier) {
            $dateCreation = Carbon::parse($courrier->created_at);
            $dateTraitement = Carbon::parse($courrier->date_traitement);
            return $dateCreation->diffInDays($dateTraitement);
        });
        
        return round($totalJours / $courriersTraites->count(), 1);
    }
} 