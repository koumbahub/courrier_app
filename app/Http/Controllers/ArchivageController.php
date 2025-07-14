<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courrier;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Traits\LogsActivity;

class ArchivageController extends Controller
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
     * Display a listing of archived courriers
     */
    public function index(Request $request)
    {
        try {
            $query = Courrier::with(['agent', 'service'])
                ->whereNotNull('date_archivage');

            // Recherche par référence ou objet
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                      ->orWhere('objet', 'like', "%{$search}%");
                });
            }

            // Filtrage par type
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            // Filtrage par service
            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            // Filtrage par agent
            if ($request->filled('agent')) {
                $query->where('id_agent', $request->agent);
            }

            // Filtrage par date d'archivage de début
            if ($request->filled('date_archivage_debut')) {
                $query->where('date_archivage', '>=', $request->date_archivage_debut);
            }

            // Filtrage par date d'archivage de fin
            if ($request->filled('date_archivage_fin')) {
                $query->where('date_archivage', '<=', $request->date_archivage_fin . ' 23:59:59');
            }

            // Filtrage par date de réception
            if ($request->filled('date_reception_debut')) {
                $query->where('date_reception', '>=', $request->date_reception_debut);
            }

            if ($request->filled('date_reception_fin')) {
                $query->where('date_reception', '<=', $request->date_reception_fin . ' 23:59:59');
            }

            // Tri
            $sortBy = $request->get('sort_by', 'date_archivage');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $courriers = $query->paginate(15);
            $services = Service::all();
            $agents = User::all();

            // Statistiques d'archivage
            $stats = $this->getArchivageStats();

            // Log de l'activité
            Log::info('Archivage consulté', [
                'user_id' => Auth::id(),
                'filters' => $request->all()
            ]);

            return view('archivage.index', compact('courriers', 'services', 'agents', 'stats'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'archivage', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la récupération de l\'archivage : ' . $e->getMessage());
        }
    }

    /**
     * Show the specified archived courrier
     */
    public function show(string $id)
    {
        try {
            $courrier = Courrier::with(['agent', 'service'])
                ->whereNotNull('date_archivage')
                ->findOrFail($id);
            
            // Log de l'activité
            Log::info('Courrier archivé consulté', [
                'viewed_by' => Auth::id(),
                'courrier_id' => $courrier->id
            ]);
            
            return view('archivage.show', compact('courrier'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la consultation du courrier archivé', [
                'viewed_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('archivage.index')
                ->with('error', 'Courrier archivé non trouvé.');
        }
    }

    /**
     * Restore archived courrier
     */
    public function restore(string $id)
    {
        try {
            $courrier = Courrier::whereNotNull('date_archivage')->findOrFail($id);
            
            DB::beginTransaction();
            
            $courrier->update([
                'date_archivage' => null,
                'statut' => 'traite' // Remettre en statut traité
            ]);
            
            DB::commit();

            // Log de l'activité
            $this->logActivity('Courrier restauré', [
                'restored_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'reference' => $courrier->reference
            ]);
            
            return redirect()->route('archivage.index')
                ->with('success', 'Courrier restauré avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la restauration du courrier', [
                'restored_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la restauration : ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete archived courrier
     */
    public function destroy(string $id)
    {
        try {
            $courrier = Courrier::whereNotNull('date_archivage')->findOrFail($id);
            
            DB::beginTransaction();
            
            // Supprimer le fichier PDF s'il existe
            if ($courrier->fichier_pdf) {
                Storage::disk('public')->delete($courrier->fichier_pdf);
            }
            
            $courrier->delete();
            
            DB::commit();

            // Log de l'activité
            $this->logActivity('Courrier archivé supprimé définitivement', [
                'deleted_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'reference' => $courrier->reference
            ]);
            
            return redirect()->route('archivage.index')
                ->with('success', 'Courrier supprimé définitivement !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression définitive du courrier', [
                'deleted_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Export archived courriers to CSV
     */
    public function export(Request $request)
    {
        try {
            $query = Courrier::with(['agent', 'service'])
                ->whereNotNull('date_archivage');

            // Appliquer les mêmes filtres que pour l'index
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                      ->orWhere('objet', 'like', "%{$search}%");
                });
            }

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            if ($request->filled('agent')) {
                $query->where('id_agent', $request->agent);
            }

            $courriers = $query->get();

            $filename = 'archivage_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($courriers) {
                $file = fopen('php://output', 'w');
                
                // En-têtes
                fputcsv($file, ['ID', 'Référence', 'Objet', 'Type', 'Statut', 'Date réception', 'Date archivage', 'Agent', 'Service']);
                
                // Données
                foreach ($courriers as $courrier) {
                    fputcsv($file, [
                        $courrier->id,
                        $courrier->reference,
                        $courrier->objet,
                        $courrier->type,
                        $courrier->statut,
                        $courrier->date_reception,
                        $courrier->date_archivage,
                        $courrier->agent ? $courrier->agent->nom . ' ' . $courrier->agent->prenom : '',
                        $courrier->service ? $courrier->service->nom : ''
                    ]);
                }
                
                fclose($file);
            };

            // Log de l'activité
            Log::info('Export de l\'archivage', [
                'exported_by' => Auth::id(),
                'count' => $courriers->count()
            ]);

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'export de l\'archivage', [
                'exported_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions (restore or delete multiple courriers)
     */
    public function bulkAction(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'action' => 'required|in:restore,delete',
            'courriers' => 'required|array',
            'courriers.*' => 'exists:courriers,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Action invalide.');
        }

        try {
            DB::beginTransaction();

            $courriers = Courrier::whereIn('id', $request->courriers)
                ->whereNotNull('date_archivage')
                ->get();
            
            $processedCount = 0;

            foreach ($courriers as $courrier) {
                if ($request->action === 'restore') {
                    $courrier->update([
                        'date_archivage' => null,
                        'statut' => 'traite'
                    ]);
                } elseif ($request->action === 'delete') {
                    // Supprimer le fichier PDF s'il existe
                    if ($courrier->fichier_pdf) {
                        Storage::disk('public')->delete($courrier->fichier_pdf);
                    }
                    $courrier->delete();
                }
                $processedCount++;
            }

            DB::commit();

            // Log de l'activité
            Log::info('Action en masse sur l\'archivage', [
                'action_by' => Auth::id(),
                'action' => $request->action,
                'courriers_count' => count($request->courriers),
                'processed_count' => $processedCount
            ]);

            $actionText = $request->action === 'restore' ? 'restauré(s)' : 'supprimé(s)';
            return redirect()->route('archivage.index')
                ->with('success', "{$processedCount} courrier(s) {$actionText} avec succès !");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'action en masse sur l\'archivage', [
                'action_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en masse : ' . $e->getMessage());
        }
    }

    /**
     * Get archivage statistics
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_archives' => Courrier::whereNotNull('date_archivage')->count(),
                'archives_ce_mois' => Courrier::whereNotNull('date_archivage')
                    ->where('date_archivage', '>=', Carbon::now()->startOfMonth())
                    ->count(),
                'archives_par_service' => Courrier::with('service')
                    ->whereNotNull('date_archivage')
                    ->select('id_service', DB::raw('count(*) as total'))
                    ->groupBy('id_service')
                    ->get(),
                'archives_par_type' => Courrier::whereNotNull('date_archivage')
                    ->select('type', DB::raw('count(*) as total'))
                    ->groupBy('type')
                    ->get(),
                'archives_par_mois' => Courrier::whereNotNull('date_archivage')
                    ->select(
                        DB::raw('YEAR(date_archivage) as year'),
                        DB::raw('MONTH(date_archivage) as month'),
                        DB::raw('count(*) as total')
                    )
                    ->where('date_archivage', '>=', Carbon::now()->subMonths(12))
                    ->groupBy('year', 'month')
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get()
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques d\'archivage', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }

    /**
     * Get archivage statistics
     */
    private function getArchivageStats()
    {
        return [
            'total_archives' => Courrier::whereNotNull('date_archivage')->count(),
            'archives_ce_mois' => Courrier::whereNotNull('date_archivage')
                ->where('date_archivage', '>=', Carbon::now()->startOfMonth())
                ->count(),
            'archives_aujourd_hui' => Courrier::whereNotNull('date_archivage')
                ->whereDate('date_archivage', Carbon::today())
                ->count(),
            'espace_disque_utilise' => $this->getDiskSpaceUsed()
        ];
    }

    /**
     * Calculate disk space used by archived files
     */
    private function getDiskSpaceUsed()
    {
        $archivedCourriers = Courrier::whereNotNull('date_archivage')
            ->whereNotNull('fichier_pdf')
            ->get();
        
        $totalSize = 0;
        foreach ($archivedCourriers as $courrier) {
            $filePath = storage_path('app/public/' . $courrier->fichier_pdf);
            if (file_exists($filePath)) {
                $totalSize += filesize($filePath);
            }
        }
        
        return $this->formatBytes($totalSize);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
} 