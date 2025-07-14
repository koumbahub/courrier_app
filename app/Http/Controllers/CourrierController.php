<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courrier;
use App\Services\WorkflowService;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Traits\LogsActivity;
use App\Events\CourrierCreated;
use App\Events\CourrierUpdated;
use App\Events\CourrierAssigned;
use App\Services\NotificationService;
use App\Notifications\CourrierStatusChangedNotification;

class CourrierController extends Controller
{
    use LogsActivity;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('position.permission:courrier.voir')->only(['index', 'show']);
        $this->middleware('position.permission:courrier.creer')->only(['create', 'store']);
        $this->middleware('position.permission:courrier.modifier')->only(['edit', 'update']);
        $this->middleware('position.permission:courrier.supprimer')->only(['destroy']);
        $this->middleware('position.permission:courrier.assigner')->only(['assign', 'assignService']);
        $this->middleware('position.permission:courrier.changer_statut')->only(['changeStatus']);
        $this->middleware('position.permission:courrier.exporter')->only(['export']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Courrier::with(['agent', 'service']);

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

            // Filtrage par statut
            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }

            // Filtrage par agent
            if ($request->filled('agent')) {
                $query->where('id_agent', $request->agent);
            }

            // Filtrage par service
            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            // Filtrage par délai
            if ($request->filled('delai')) {
                switch ($request->delai) {
                    case 'en_retard':
                        $query->enRetard();
                        break;
                    case 'delai_proche':
                        $query->delaiProche();
                        break;
                    case 'avec_delai':
                        $query->whereNotNull('date_limite');
                        break;
                }
            }

            // Filtrage par biosurveillance
            if ($request->filled('biosurveillance')) {
                switch ($request->biosurveillance) {
                    case 'oui':
                        $query->biosurveillance();
                        break;
                    case 'critique':
                        $query->urgenceCritique();
                        break;
                }
            }

            // Filtrage par date de réception
            if ($request->filled('date_debut')) {
                $query->where('date_reception', '>=', $request->date_debut);
            }

            if ($request->filled('date_fin')) {
                $query->where('date_reception', '<=', $request->date_fin);
            }

            // Tri
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $courriers = $query->paginate(15);
            $agents = User::all();
            $services = Service::all();
            $statuts = ['arrive', 'impute_division', 'decharge_secretaire', 'impute_agent', 'en_cours', 'traite', 'archive'];

            // Statistiques des délais et biosurveillance
            // SUPPRIMER : $delaisStats = $this->biosurveillanceService->getDelaisStats();
            // SUPPRIMER : $biosurveillanceStats = $this->biosurveillanceService->getBiosurveillanceStats();

            // Log de l'activité
            Log::info('Liste des courriers consultée', [
                'user_id' => Auth::id(),
                'filters' => $request->all()
            ]);

            return view('courriers.index', compact('courriers', 'agents', 'services', 'statuts'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des courriers', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la récupération des courriers : ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $agents = User::all();
            $services = Service::all();
            return view('courriers.create', compact('agents', 'services'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire de création', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->route('courriers.index')
                ->with('error', 'Erreur lors du chargement du formulaire : ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reference' => 'required|string|max:255|unique:courriers,reference',
            'objet' => 'required|string|max:500',
            'origine' => 'required|string|max:500',
            'type' => 'required|in:arrive,depart',
            'statut' => 'required|string|max:100',
            'date_reception' => 'nullable|date|before_or_equal:today',
            'date_traitement' => 'nullable|date|after_or_equal:date_reception',
            'id_agent' => 'nullable|exists:users,id',
            'id_service' => 'nullable|exists:services,id',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            
            // Validation des délais réglementaires
            'date_limite' => 'nullable|date|after_or_equal:date_reception',
            'delai_reglementaire_jours' => 'nullable|integer|min:1',
            'motif_delai' => 'nullable|string|max:1000',
            
            // Validation des alertes biosécurité
            // SUPPRIMER : 'alerte_biosurveillance' => 'boolean',
            // SUPPRIMER : 'type_alerte_bio' => 'nullable|in:biosurveillance,sanitaire,reglementaire,autre',
            // SUPPRIMER : 'description_alerte' => 'nullable|string|max:1000',
            // SUPPRIMER : 'niveau_urgence_bio' => 'nullable|in:faible,moyen,eleve,critique',
        ], [
            'reference.required' => 'La référence est requise.',
            'reference.unique' => 'Cette référence existe déjà.',
            'objet.required' => 'L\'objet est requis.',
            'type.required' => 'Le type est requis.',
            'type.in' => 'Le type doit être "arrive" ou "depart".',
            'statut.required' => 'Le statut est requis.',
            'date_reception.before_or_equal' => 'La date de réception ne peut pas être dans le futur.',
            'date_traitement.after_or_equal' => 'La date de traitement doit être après la date de réception.',
            'id_agent.exists' => 'L\'agent sélectionné n\'existe pas.',
            'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            'fichier_pdf.file' => 'Le fichier doit être un fichier valide.',
            'fichier_pdf.mimes' => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max' => 'Le fichier ne peut pas dépasser 10MB.',
            'date_limite.after_or_equal' => 'La date limite doit être après la date de réception.',
            'delai_reglementaire_jours.integer' => 'Le délai doit être un nombre entier.',
            'delai_reglementaire_jours.min' => 'Le délai doit être d\'au moins 1 jour.',
            // SUPPRIMER : 'type_alerte_bio.in' => 'Le type d\'alerte biosécurité n\'est pas valide.',
            // SUPPRIMER : 'niveau_urgence_bio.in' => 'Le niveau d\'urgence biosécurité n\'est pas valide.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except(['fichier_pdf']);
        
            // Gestion du fichier PDF
            if ($request->hasFile('fichier_pdf')) {
                $file = $request->file('fichier_pdf');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('courriers', $fileName, 'public');
                $data['fichier_pdf'] = $filePath;
            }

            $courrier = Courrier::create($data);
            
            DB::commit();

            // Log de l'activité
            $this->logActivity('Courrier créé', [
                'created_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'reference' => $courrier->reference,
                'type' => $courrier->type
            ]);

            // Déclencher l'événement de notification
            event(new CourrierCreated($courrier, Auth::user()));
            
            // Créer la notification en base de données
            NotificationService::courrierCreated($courrier, Auth::user());
            
            // Vérifier les alertes biosécurité si applicable
            // SUPPRIMER : if ($courrier->alerte_biosurveillance) {
            // SUPPRIMER :     $this->biosurveillanceService->checkAlertesBiosurveillance();
            // SUPPRIMER : }
            
            return redirect()->route('courriers.index')
                ->with('success', 'Courrier créé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du courrier', [
                'created_by' => Auth::id(),
                'error' => $e->getMessage(),
                'data' => $request->except(['fichier_pdf'])
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la création du courrier : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $courrier = Courrier::with(['agent', 'service'])->findOrFail($id);
            $workflowService = new WorkflowService();
            $transitions = $workflowService->getEnabledTransitions($courrier);
            
            // Récupérer les notes du courrier
            $notes = \App\Models\Note::where('courrier_id', $courrier->id)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Récupérer l'historique du courrier
            $historiques = \App\Models\Historique::where('courrier_id', $courrier->id)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Récupérer tous les agents pour le modal d'assignation
            $agents = User::with('service')->get();
            
            // Récupérer tous les services pour le modal d'assignation de service
            $services = Service::all();
            
            // Définir les statuts disponibles pour le modal de changement de statut
            $statuts = ['arrive', 'impute_division', 'decharge_secretaire', 'impute_agent', 'en_cours', 'traite', 'archive'];
            
            // Log de l'activité
            Log::info('Courrier consulté', [
                'viewed_by' => Auth::id(),
                'courrier_id' => $courrier->id
            ]);
            
            return view('courriers.show', compact('courrier', 'transitions', 'notes', 'historiques', 'agents', 'services', 'statuts'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la consultation du courrier', [
                'viewed_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('courriers.index')
                ->with('error', 'Courrier non trouvé.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            $agents = User::all();
            $services = Service::all();
            return view('courriers.edit', compact('courrier', 'agents', 'services'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire d\'édition', [
                'edited_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('courriers.index')
                ->with('error', 'Courrier non trouvé.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $courrier = Courrier::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'reference' => 'required|string|max:255|unique:courriers,reference,' . $id,
            'objet' => 'required|string|max:500',
            'origine' => 'required|string|max:500',
            'type' => 'required|in:arrive,depart',
            'statut' => 'required|string|max:100',
            'date_reception' => 'nullable|date|before_or_equal:today',
            'date_traitement' => 'nullable|date|after_or_equal:date_reception',
            'id_agent' => 'nullable|exists:users,id',
            'id_service' => 'nullable|exists:services,id',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'reference.required' => 'La référence est requise.',
            'reference.unique' => 'Cette référence existe déjà.',
            'objet.required' => 'L\'objet est requis.',
            'type.required' => 'Le type est requis.',
            'type.in' => 'Le type doit être "arrive" ou "depart".',
            'statut.required' => 'Le statut est requis.',
            'date_reception.before_or_equal' => 'La date de réception ne peut pas être dans le futur.',
            'date_traitement.after_or_equal' => 'La date de traitement doit être après la date de réception.',
            'id_agent.exists' => 'L\'agent sélectionné n\'existe pas.',
            'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            'fichier_pdf.file' => 'Le fichier doit être un fichier valide.',
            'fichier_pdf.mimes' => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max' => 'Le fichier ne peut pas dépasser 10MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except(['fichier_pdf']);
            
            // Gestion du fichier PDF
            if ($request->hasFile('fichier_pdf')) {
                // Supprimer l'ancien fichier s'il existe
                if ($courrier->fichier_pdf) {
                    Storage::disk('public')->delete($courrier->fichier_pdf);
                }
                
                $file = $request->file('fichier_pdf');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('courriers', $fileName, 'public');
                $data['fichier_pdf'] = $filePath;
            }
            
            $oldData = $courrier->toArray();
            $courrier->update($data);
            
            DB::commit();

            // Log de l'activité
            $this->logActivity('Courrier mis à jour', [
                'updated_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'changes' => $request->except(['fichier_pdf'])
            ]);

            // Déclencher l'événement de notification
            $changes = array_diff_assoc($courrier->toArray(), $oldData);
            event(new CourrierUpdated($courrier, Auth::user(), $changes));
            
            // Créer la notification en base de données
            NotificationService::courrierUpdated($courrier, Auth::user(), $changes);
            
            return redirect()->route('courriers.index')
                ->with('success', 'Courrier mis à jour avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du courrier', [
                'updated_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du courrier : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            
            DB::beginTransaction();
            
            // Supprimer le fichier PDF s'il existe
            if ($courrier->fichier_pdf) {
                Storage::disk('public')->delete($courrier->fichier_pdf);
            }
            
        $courrier->delete();
            
            DB::commit();

            // Log de l'activité
            $this->logActivity('Courrier supprimé', [
                'deleted_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'reference' => $courrier->reference
            ]);
            
            return redirect()->route('courriers.index')
                ->with('success', 'Courrier supprimé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression du courrier', [
                'deleted_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('courriers.index')
                ->with('error', 'Erreur lors de la suppression du courrier : ' . $e->getMessage());
        }
    }

    /**
     * Assigner un service à un courrier
     */
    public function assignService(Request $request, $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            
            $request->validate([
                'id_service' => 'nullable|exists:services,id',
            ], [
                'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            ]);

            $oldServiceId = $courrier->id_service;
            
            // Mettre à jour le service
            $courrier->update([
                'id_service' => $request->id_service
            ]);

            // Log de l'activité
            $this->logActivity('Service assigné', [
                'assigned_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'old_service_id' => $oldServiceId,
                'new_service_id' => $request->id_service
            ]);

            return redirect()->back()->with('success', 'Service assigné avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'assignation du service', [
                'assigned_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation : ' . $e->getMessage());
        }
    }

    /**
     * Assigner un agent à un courrier
     */
    public function assign(Request $request, $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            
            $request->validate([
                'agent_id' => 'required|exists:users,id',
            ], [
                'agent_id.required' => 'Veuillez sélectionner un agent.',
                'agent_id.exists' => 'L\'agent sélectionné n\'existe pas.',
            ]);

            $oldAgentId = $courrier->id_agent;
            $oldStatus = $courrier->statut;
            $newAgent = User::find($request->agent_id);
            
            // Mettre à jour l'agent et le statut
            $courrier->update([
                'id_agent' => $request->agent_id,
                'statut' => 'impute_agent'
            ]);

            // Créer une notification pour l'agent assigné
            if ($newAgent) {
                NotificationService::courrierAssigned($courrier, Auth::user(), $newAgent);
            }

            // Créer une notification pour le changement de statut
            NotificationService::courrierStatusChanged($courrier, Auth::user(), $oldStatus, 'impute_agent');

            // Log de l'activité
            $this->logActivity('Agent assigné', [
                'assigned_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'old_agent_id' => $oldAgentId,
                'new_agent_id' => $request->agent_id,
                'old_statut' => $oldStatus,
                'new_statut' => 'impute_agent'
            ]);

            return redirect()->back()->with('success', 'Agent assigné avec succès ! Le statut du courrier a été mis à jour vers "Imputé agent".');
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'assignation de l\'agent', [
                'assigned_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors de l\'assignation : ' . $e->getMessage());
        }
    }

    /**
     * Changer le statut d'un courrier
     */
    public function changeStatus(Request $request, $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            
            $request->validate([
                'statut' => 'required|in:arrive,impute_division,decharge_secretaire,impute_agent,en_cours,traite,archive',
            ], [
                'statut.required' => 'Le statut est requis.',
                'statut.in' => 'Le statut doit être valide.',
            ]);

            $oldStatus = $courrier->statut;
            $courrier->update(['statut' => $request->statut]);

            // Créer une notification pour le changement de statut
            NotificationService::courrierStatusChanged($courrier, Auth::user(), $oldStatus, $request->statut);

            // Log de l'activité
            $this->logActivity('Statut changé', [
                'changed_by' => Auth::id(),
                'courrier_id' => $courrier->id,
                'old_statut' => $oldStatus,
                'new_statut' => $request->statut
            ]);

            return redirect()->back()->with('success', 'Statut changé avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur lors du changement de statut', [
                'changed_by' => Auth::id(),
                'courrier_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()->with('error', 'Erreur lors du changement de statut : ' . $e->getMessage());
        }
    }

    /**
     * Appliquer une transition de workflow
     */
    public function appliquerTransition(Request $request, $id)
    {
        try {
            $courrier = Courrier::findOrFail($id);
            $transition = $request->input('transition');
            $workflowService = new WorkflowService();
            
            // Vérifier les permissions (à implémenter selon votre système)
            $permission = 'courrier.' . $transition;
            $user = Auth::user();
            
            // TODO: Implémenter la vérification des permissions
            // if (!$user || !$user->hasPermission($permission)) {
            //     return back()->with('error', 'Vous n\'êtes pas autorisé à effectuer cette action.');
            // }
            
            if ($workflowService->can($courrier, $transition)) {
                DB::beginTransaction();
                $oldStatus = $courrier->statut;
                $workflowService->apply($courrier, $transition);
                $courrier->save();
                DB::commit();

                // Log de l'activité
                $this->logActivity('Transition appliquée', [
                    'applied_by' => Auth::id(),
                    'courrier_id' => $courrier->id,
                    'transition' => $transition,
                    'old_statut' => $oldStatus,
                    'new_statut' => $courrier->statut
                ]);

                // NOTIFICATIONS EMAIL
                Log::info('Début des notifications email', [
                    'courrier_id' => $courrier->id,
                    'nouveau_statut' => $courrier->statut,
                    'ancien_statut' => $oldStatus
                ]);

                if ($courrier->statut === 'impute_division') {
                    // Chef de division
                    $chef = \App\Models\User::where('id_service', $courrier->id_service)
                        ->whereHas('position', function($q) { $q->where('nom', 'chef de division'); })
                        ->first();
                    
                    Log::info('Recherche chef de division', [
                        'service_id' => $courrier->id_service,
                        'chef_trouve' => $chef ? true : false,
                        'chef_email' => $chef ? $chef->email : null
                    ]);
                    
                    if ($chef) {
                        try {
                            $chef->notify(new CourrierStatusChangedNotification($courrier, $oldStatus, $courrier->statut));
                            Log::info('Notification envoyée au chef de division', [
                                'chef_id' => $chef->id,
                                'chef_email' => $chef->email
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Erreur notification chef de division', [
                                'chef_id' => $chef->id,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                    
                    // Secrétaire de division
                    $secretaire = \App\Models\User::where('id_service', $courrier->id_service)
                        ->whereHas('position', function($q) { $q->where('nom', 'secrétaire de division'); })
                        ->first();
                    
                    Log::info('Recherche secrétaire de division', [
                        'service_id' => $courrier->id_service,
                        'secretaire_trouve' => $secretaire ? true : false,
                        'secretaire_email' => $secretaire ? $secretaire->email : null
                    ]);
                    
                    if ($secretaire) {
                        try {
                            $secretaire->notify(new CourrierStatusChangedNotification($courrier, $oldStatus, $courrier->statut));
                            Log::info('Notification envoyée au secrétaire de division', [
                                'secretaire_id' => $secretaire->id,
                                'secretaire_email' => $secretaire->email
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Erreur notification secrétaire de division', [
                                'secretaire_id' => $secretaire->id,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                }
                
                if ($courrier->statut === 'impute_agent' && $courrier->id_agent) {
                    $agent = \App\Models\User::find($courrier->id_agent);
                    
                    Log::info('Recherche agent assigné', [
                        'agent_id' => $courrier->id_agent,
                        'agent_trouve' => $agent ? true : false,
                        'agent_email' => $agent ? $agent->email : null
                    ]);
                    
                    if ($agent) {
                        try {
                            $agent->notify(new CourrierStatusChangedNotification($courrier, $oldStatus, $courrier->statut));
                            Log::info('Notification envoyée à l\'agent', [
                                'agent_id' => $agent->id,
                                'agent_email' => $agent->email
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Erreur notification agent', [
                                'agent_id' => $agent->id,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                }
                
                Log::info('Fin des notifications email');
                // FIN NOTIFICATIONS EMAIL

                return back()->with('success', 'Transition appliquée avec succès !');
            }
            
            return back()->with('error', 'Transition impossible.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'application de la transition', [
                'applied_by' => Auth::id(),
                'courrier_id' => $id,
                'transition' => $request->input('transition'),
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de l\'application de la transition : ' . $e->getMessage());
        }
    }

    /**
     * Export courriers to CSV
     */
    public function export(Request $request)
    {
        try {
            $query = Courrier::with(['agent', 'service']);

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

            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }

            if ($request->filled('agent')) {
                $query->where('id_agent', $request->agent);
            }

            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            $courriers = $query->get();

            $filename = 'courriers_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($courriers) {
                $file = fopen('php://output', 'w');
                
                // En-têtes
                fputcsv($file, ['ID', 'Référence', 'Objet', 'Type', 'Statut', 'Date réception', 'Date traitement', 'Agent', 'Service', 'Créé le']);
                
                // Données
                foreach ($courriers as $courrier) {
                    fputcsv($file, [
                        $courrier->id,
                        $courrier->reference,
                        $courrier->objet,
                        $courrier->type,
                        $courrier->statut,
                        $courrier->date_reception,
                        $courrier->date_traitement,
                        $courrier->agent ? $courrier->agent->nom . ' ' . $courrier->agent->prenom : '',
                        $courrier->service ? $courrier->service->nom : '',
                        $courrier->created_at->format('d/m/Y H:i')
                    ]);
                }
                
                fclose($file);
            };

            // Log de l'activité
            Log::info('Export des courriers', [
                'exported_by' => Auth::id(),
                'count' => $courriers->count()
            ]);

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'export des courriers', [
                'exported_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions (delete multiple courriers)
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete,archive',
            'courriers' => 'required|array',
            'courriers.*' => 'exists:courriers,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Action invalide.');
        }

        try {
            DB::beginTransaction();

            $courriers = Courrier::whereIn('id', $request->courriers)->get();
            $processedCount = 0;

            foreach ($courriers as $courrier) {
                if ($request->action === 'delete') {
                    // Supprimer le fichier PDF s'il existe
                    if ($courrier->fichier_pdf) {
                        Storage::disk('public')->delete($courrier->fichier_pdf);
                    }
                    $courrier->delete();
                } elseif ($request->action === 'archive') {
                    $courrier->update(['date_archivage' => now()]);
                }
                $processedCount++;
            }

            DB::commit();

            // Log de l'activité
            Log::info('Action en masse sur les courriers', [
                'action_by' => Auth::id(),
                'action' => $request->action,
                'courriers_count' => count($request->courriers),
                'processed_count' => $processedCount
            ]);

            return redirect()->route('courriers.index')
                ->with('success', "{$processedCount} courrier(s) traités avec succès !");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de l\'action en masse', [
                'action_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'action en masse : ' . $e->getMessage());
        }
    }

    /**
     * Vérifier les délais réglementaires (commande artisan)
     */
    public function checkDelais()
    {
        try {
            // SUPPRIMER : $this->biosurveillanceService->checkDelaisReglementaires();
            return response()->json(['message' => 'Vérification des délais terminée']);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification des délais', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la vérification'], 500);
        }
    }

    /**
     * Vérifier les alertes biosurveillance (commande artisan)
     */
    public function checkBiosurveillance()
    {
        try {
            // SUPPRIMER : $this->biosurveillanceService->checkAlertesBiosurveillance();
            return response()->json(['message' => 'Vérification des alertes biosurveillance terminée']);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la vérification des alertes biosurveillance', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la vérification'], 500);
        }
    }

    /**
     * Obtenir les statistiques des délais
     */
    public function getDelaisStats()
    {
        try {
            // SUPPRIMER : $stats = $this->biosurveillanceService->getDelaisStats();
            return response()->json([]); // Retourner un tableau vide ou une réponse appropriée
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques de délais', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }

    /**
     * Obtenir les statistiques de biosurveillance
     */
    public function getBiosurveillanceStats()
    {
        try {
            // SUPPRIMER : $stats = $this->biosurveillanceService->getBiosurveillanceStats();
            return response()->json([]); // Retourner un tableau vide ou une réponse appropriée
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques de biosurveillance', [
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }
}
