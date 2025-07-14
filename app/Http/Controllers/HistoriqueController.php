<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Historique;
use App\Models\Courrier;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Traits\LogsActivity;

class HistoriqueController extends Controller
{
    use LogsActivity;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Historique::with(['courrier', 'user']);

            // Recherche par action ou description
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('action', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('courrier', function($subQuery) use ($search) {
                          $subQuery->where('reference', 'like', "%{$search}%")
                                  ->orWhere('objet', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user', function($subQuery) use ($search) {
                          $subQuery->where('nom', 'like', "%{$search}%")
                                  ->orWhere('prenom', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            // Filtrage par action
            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            // Filtrage par utilisateur
            if ($request->filled('user')) {
                $query->where('user_id', $request->user);
            }

            // Filtrage par courrier
            if ($request->filled('courrier')) {
                $query->where('courrier_id', $request->courrier);
            }

            // Filtrage par date de début
            if ($request->filled('date_debut')) {
                $query->where('created_at', '>=', $request->date_debut);
            }

            // Filtrage par date de fin
            if ($request->filled('date_fin')) {
                $query->where('created_at', '<=', $request->date_fin . ' 23:59:59');
            }

            // Filtrage par type d'action
            if ($request->filled('type_action')) {
                $query->where('type_action', $request->type_action);
            }

            // Tri
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $historiques = $query->paginate(20);
            $users = User::all();
            $courriers = Courrier::all();
            $actions = Historique::distinct()->pluck('action')->toArray();
            $typeActions = Historique::distinct()->pluck('type_action')->toArray();

            // Log de l'activité
            Log::info('Historique consulté', [
                'user_id' => Auth::id(),
                'filters' => $request->all()
            ]);

            return view('historique.index', compact('historiques', 'users', 'courriers', 'actions', 'typeActions'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'historique', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la récupération de l\'historique : ' . $e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function show(string $id)
    {
        try {
            $historique = Historique::with(['courrier', 'user'])->findOrFail($id);
            
            // Log de l'activité
            Log::info('Détail historique consulté', [
                'viewed_by' => Auth::id(),
                'historique_id' => $historique->id
            ]);
            
            return view('historique.show', compact('historique'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la consultation du détail historique', [
                'viewed_by' => Auth::id(),
                'historique_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('historique.index')
                ->with('error', 'Historique non trouvé.');
        }
    }

    /**
     * Export historique to CSV
     */
    public function export(Request $request)
    {
        try {
            $query = Historique::with(['courrier', 'user']);

            // Appliquer les mêmes filtres que pour l'index
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('action', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('courrier', function($subQuery) use ($search) {
                          $subQuery->where('reference', 'like', "%{$search}%")
                                  ->orWhere('objet', 'like', "%{$search}%");
                      })
                      ->orWhereHas('user', function($subQuery) use ($search) {
                          $subQuery->where('nom', 'like', "%{$search}%")
                                  ->orWhere('prenom', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            if ($request->filled('user')) {
                $query->where('user_id', $request->user);
            }

            if ($request->filled('courrier')) {
                $query->where('courrier_id', $request->courrier);
            }

            if ($request->filled('date_debut')) {
                $query->where('created_at', '>=', $request->date_debut);
            }

            if ($request->filled('date_fin')) {
                $query->where('created_at', '<=', $request->date_fin . ' 23:59:59');
            }

            $historiques = $query->get();

            $filename = 'historique_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($historiques) {
                $file = fopen('php://output', 'w');
                
                // En-têtes
                fputcsv($file, ['ID', 'Action', 'Description', 'Utilisateur', 'Courrier', 'Type Action', 'Date']);
                
                // Données
                foreach ($historiques as $historique) {
                    fputcsv($file, [
                        $historique->id,
                        $historique->action,
                        $historique->description,
                        $historique->user ? $historique->user->nom . ' ' . $historique->user->prenom : 'N/A',
                        $historique->courrier ? $historique->courrier->reference : 'N/A',
                        $historique->type_action,
                        $historique->created_at->format('d/m/Y H:i:s')
                    ]);
                }
                
                fclose($file);
            };

            // Log de l'activité
            Log::info('Export de l\'historique', [
                'exported_by' => Auth::id(),
                'count' => $historiques->count()
            ]);

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'export de l\'historique', [
                'exported_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
        }
    }

    /**
     * Get statistics for historique
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_actions' => Historique::count(),
                'actions_aujourd_hui' => Historique::whereDate('created_at', Carbon::today())->count(),
                'actions_ce_mois' => Historique::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
                'actions_par_type' => Historique::select('type_action', DB::raw('count(*) as total'))
                    ->groupBy('type_action')
                    ->get(),
                'actions_par_utilisateur' => Historique::with('user')
                    ->select('user_id', DB::raw('count(*) as total'))
                    ->groupBy('user_id')
                    ->orderBy('total', 'desc')
                    ->limit(10)
                    ->get(),
                'actions_par_jour' => Historique::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as total')
                )
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques de l\'historique', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }

    /**
     * Clear old historique entries
     */
    public function clearOldEntries(Request $request)
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'days' => 'required|integer|min:30|max:365',
            ], [
                'days.required' => 'Le nombre de jours est requis.',
                'days.integer' => 'Le nombre de jours doit être un entier.',
                'days.min' => 'Le nombre de jours doit être au moins 30.',
                'days.max' => 'Le nombre de jours ne peut pas dépasser 365.',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $cutoffDate = Carbon::now()->subDays($request->days);
            $deletedCount = Historique::where('created_at', '<', $cutoffDate)->delete();

            // Log de l'activité
            Log::info('Nettoyage de l\'historique', [
                'cleared_by' => Auth::id(),
                'days' => $request->days,
                'deleted_count' => $deletedCount
            ]);

            return redirect()->route('historique.index')
                ->with('success', "{$deletedCount} entrées d'historique supprimées (plus de {$request->days} jours).");
        } catch (\Exception $e) {
            Log::error('Erreur lors du nettoyage de l\'historique', [
                'cleared_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors du nettoyage : ' . $e->getMessage());
        }
    }

    /**
     * Get historique for a specific courrier
     */
    public function getCourrierHistorique($courrierId)
    {
        try {
            $historiques = Historique::with(['user'])
                ->where('courrier_id', $courrierId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($historiques);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'historique du courrier', [
                'courrier_id' => $courrierId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération de l\'historique'], 500);
        }
    }

    /**
     * Get historique for a specific user
     */
    public function getUserHistorique($userId)
    {
        try {
            $historiques = Historique::with(['courrier'])
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json($historiques);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'historique de l\'utilisateur', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération de l\'historique'], 500);
        }
    }
} 