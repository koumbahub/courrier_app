<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Service;
use App\Models\Position;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Session;
use App\Models\AgentPosition;

class UserController extends Controller
{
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
            $query = User::with(['service', 'position', 'roles']);

            // Recherche par nom, prénom ou email
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Filtrage par service
            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            // Filtrage par position
            if ($request->filled('position')) {
                $query->where('id_position', $request->position);
            }

            // Filtrage par rôle
            if ($request->filled('role')) {
                $query->whereHas('roles', function($q) use ($request) {
                    $q->where('roles.id', $request->role);
                });
            }

            // Tri
            $sortBy = $request->get('sort_by', 'nom');
            $sortOrder = $request->get('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            $users = $query->paginate(15);
            $services = Service::all();
            $positions = Position::all();
            $roles = Role::all();

            // Log de l'activité
            Log::info('Liste des utilisateurs consultée', [
                'user_id' => Auth::id(),
                'filters' => $request->all()
            ]);

            return view('users.index', compact('users', 'services', 'positions', 'roles'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la récupération des utilisateurs : ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $services = Service::all();
            $positions = Position::all();
            $roles = Role::all();
            return view('users.create', compact('services', 'positions', 'roles'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire de création', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Erreur lors du chargement du formulaire : ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
            'prenom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|confirmed',
            'id_service' => 'nullable|exists:services,id',
            'id_position' => 'nullable|exists:positions,id',
            'date_debut_aff' => 'required|date',
            'date_fin_aff' => 'nullable|date|after_or_equal:date_debut_aff',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ], [
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'nom.regex' => 'Le nom ne peut contenir que des lettres et espaces.',
            'prenom.required' => 'Le prénom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',
            'prenom.regex' => 'Le prénom ne peut contenir que des lettres et espaces.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères.',
            'password.required' => 'Le mot de passe est requis.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            'id_position.exists' => 'La position sélectionnée n\'existe pas.',
            'date_debut_aff.required' => 'La date de début d\'affectation est requise.',
            'date_debut_aff.date' => 'La date de début doit être une date valide.',
            'date_fin_aff.date' => 'La date de fin doit être une date valide.',
            'date_fin_aff.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
            'roles.array' => 'Les rôles doivent être un tableau.',
            'roles.*.exists' => 'Un des rôles sélectionnés n\'existe pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $userData = $request->all();
            $userData['password'] = Hash::make($request->password);
            
            $user = User::create($userData);
            
            // Assigner les rôles si fournis
            if ($request->has('roles')) {
                $user->roles()->attach($request->roles);
            }
            
            // Créer l'affectation de position si une position est sélectionnée
            if ($request->filled('id_position')) {
                // Mettre à jour la date de fin des affectations actives existantes (au cas où)
                $user->agentPositions()
                    ->whereNull('date_fin_aff')
                    ->update(['date_fin_aff' => now()]);
                
                // Créer la nouvelle affectation
                AgentPosition::create([
                    'id_agent' => $user->id,
                    'id_position' => $request->id_position,
                    'date_debut_aff' => $request->date_debut_aff,
                    'date_fin_aff' => $request->filled('date_fin_aff') ? $request->date_fin_aff : null,
                ]);
            }
            
            DB::commit();

            // Log de l'activité
            Log::info('Utilisateur créé', [
                'created_by' => Auth::id(),
                'user_id' => $user->id,
                'email' => $user->email
            ]);
            
            return redirect()->route('users.index')
                ->with('success', 'Utilisateur créé avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création de l\'utilisateur', [
                'created_by' => Auth::id(),
                'error' => $e->getMessage(),
                'data' => $request->except(['password', 'password_confirmation'])
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'utilisateur : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $user = User::with(['service', 'position', 'roles', 'agentPositions.position'])->findOrFail($id);
            
            // Log de l'activité
            Log::info('Utilisateur consulté', [
                'viewed_by' => Auth::id(),
                'user_id' => $user->id
            ]);
            
            return view('users.show', compact('user'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la consultation de l\'utilisateur', [
                'viewed_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $user = User::with('roles')->findOrFail($id);
            $services = Service::all();
            $positions = Position::all();
            $roles = Role::all();
            $userRoles = $user->roles->pluck('id')->toArray();
            
            return view('users.edit', compact('user', 'services', 'positions', 'roles', 'userRoles'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire d\'édition', [
                'edited_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
            'prenom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($id),
                'max:255'
            ],
            'password' => 'nullable|string|confirmed',

            'id_service' => 'nullable|exists:services,id',
            'id_position' => 'nullable|exists:positions,id',
            'date_debut_aff' => 'required|date',
            'date_fin_aff' => 'nullable|date|after_or_equal:date_debut_aff',
        ], [
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'nom.regex' => 'Le nom ne peut contenir que des lettres et espaces.',
            'prenom.required' => 'Le prénom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 255 caractères.',
            'prenom.regex' => 'Le prénom ne peut contenir que des lettres et espaces.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',

            'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            'id_position.exists' => 'La position sélectionnée n\'existe pas.',
            'date_debut_aff.required' => 'La date de début d\'affectation est requise.',
            'date_debut_aff.date' => 'La date de début doit être une date valide.',
            'date_fin_aff.date' => 'La date de fin doit être une date valide.',
            'date_fin_aff.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ]);

        if ($validator->fails()) {
            // Log détaillé des erreurs de validation
            Log::warning('Erreurs de validation lors de la mise à jour utilisateur', [
                'user_id' => $id,
                'updated_by' => Auth::id(),
                'validation_errors' => $validator->errors()->toArray(),
                'input_data' => $request->except(['password', 'password_confirmation']),
                'request_method' => $request->method(),
                'request_url' => $request->url(),
                'user_agent' => $request->userAgent()
            ]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $userData = $request->except(['password', 'password_confirmation']);
            
            // Mettre à jour le mot de passe seulement s'il est fourni
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
                
                // Déconnecter l'utilisateur si c'est son propre mot de passe
                if ($user->id === Auth::id()) {
                    Session::flush();
                    Auth::logout();
                }
            }
            
            $user->update($userData);
            
            // Mettre à jour les rôles
            if ($request->has('roles')) {
                $user->roles()->sync($request->roles);
            } else {
                $user->roles()->detach();
            }
            
            // Gérer l'affectation de position
            if ($request->filled('id_position')) {
                // Mettre à jour la date de fin des affectations actives (sans date de fin)
                $user->agentPositions()
                    ->whereNull('date_fin_aff')
                    ->update(['date_fin_aff' => now()]);
                
                // Créer la nouvelle affectation
                AgentPosition::create([
                    'id_agent' => $user->id,
                    'id_position' => $request->id_position,
                    'date_debut_aff' => $request->date_debut_aff,
                    'date_fin_aff' => $request->filled('date_fin_aff') ? $request->date_fin_aff : null,
                ]);
            } else {
                // Si aucune position n'est sélectionnée, mettre à jour la date de fin des affectations actives
                $user->agentPositions()
                    ->whereNull('date_fin_aff')
                    ->update(['date_fin_aff' => now()]);
            }
            
            DB::commit();

            // Log de l'activité
            Log::info('Utilisateur mis à jour', [
                'updated_by' => Auth::id(),
                'user_id' => $user->id,
                'changes' => $request->except(['password', 'password_confirmation'])
            ]);
            
            return redirect()->route('users.index')
                ->with('success', 'Utilisateur mis à jour avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour de l\'utilisateur', [
                'updated_by' => Auth::id(),
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de l\'utilisateur : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Empêcher la suppression de l'utilisateur connecté
            if ($user->id === Auth::id()) {
                return redirect()->route('users.index')
                    ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            }
            
            $forceDelete = $request->has('force');
            
            // Vérifier si l'utilisateur a des positions assignées
            if ($user->agentPositions()->count() > 0 && !$forceDelete) {
                return redirect()->route('users.index')
                    ->with('error', 'Impossible de supprimer cet utilisateur car il a des positions assignées. Utilisez l\'option "Forcer la suppression" pour supprimer malgré tout.');
            }
            
            // Vérifier si l'utilisateur a des courriers assignés
            if ($user->courriers()->count() > 0 && !$forceDelete) {
                return redirect()->route('users.index')
                    ->with('error', 'Impossible de supprimer cet utilisateur car il a des courriers assignés. Utilisez l\'option "Forcer la suppression" pour supprimer malgré tout.');
            }
            
            DB::beginTransaction();
            
            // Si suppression forcée, supprimer d'abord les courriers et positions
            if ($forceDelete) {
                // Supprimer les courriers assignés
                $user->courriers()->delete();
                
                // Supprimer les positions assignées
                $user->agentPositions()->delete();
                
                // Supprimer les notes créées par l'utilisateur
                $user->notes()->delete();
                
                // Supprimer les notifications de l'utilisateur
                $user->notifications()->delete();
                
                // Supprimer l'historique lié à l'utilisateur
                $user->historiques()->delete();
            }
            
            // Supprimer les relations avec les rôles
            $user->roles()->detach();
            
            $user->delete();
            
            DB::commit();

            // Log de l'activité
            Log::info('Utilisateur supprimé', [
                'deleted_by' => Auth::id(),
                'user_id' => $user->id,
                'email' => $user->email,
                'force_delete' => $forceDelete
            ]);
            
            $message = $forceDelete 
                ? 'Utilisateur supprimé avec succès (suppression forcée incluant tous les éléments associés) !'
                : 'Utilisateur supprimé avec succès !';
            
            return redirect()->route('users.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression de l\'utilisateur', [
                'deleted_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Erreur lors de la suppression de l\'utilisateur : ' . $e->getMessage());
        }
    }

    /**
     * Edit user positions
     */
    public function editPositions($id)
    {
        try {
            $user = User::with('agentPositions.position')->findOrFail($id);
            $positions = Position::all();
            $userPositions = $user->agentPositions->pluck('id_position')->toArray();
            
            // Récupérer les informations de dates si l'utilisateur a une position assignée
            $currentPosition = $user->agentPositions->first();
            $dateDebut = $currentPosition ? $currentPosition->date_debut_aff : date('Y-m-d');
            $dateFin = $currentPosition ? $currentPosition->date_fin_aff : null;
            
            return view('users.positions', compact('user', 'positions', 'userPositions', 'dateDebut', 'dateFin'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des positions', [
                'edited_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('users.index')
                ->with('error', 'Utilisateur non trouvé.');
        }
    }

    /**
     * Update user positions
     */
    public function updatePositions(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'position' => 'nullable|exists:positions,id',
            'date_debut_aff' => 'required|date',
            'date_fin_aff' => 'nullable|date|after_or_equal:date_debut_aff',
        ], [
            'position.exists' => 'La position sélectionnée n\'existe pas.',
            'date_debut_aff.required' => 'La date de début est obligatoire.',
            'date_debut_aff.date' => 'La date de début doit être une date valide.',
            'date_fin_aff.date' => 'La date de fin doit être une date valide.',
            'date_fin_aff.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            
            $user = User::findOrFail($id);
            
            // Mettre à jour la date de fin des affectations actives (sans date de fin)
            $user->agentPositions()
                ->whereNull('date_fin_aff')
                ->update(['date_fin_aff' => now()]);
            
            // Créer la nouvelle assignation si une position est sélectionnée
            if ($request->filled('position')) {
                $position = Position::find($request->position);
                if ($position) {
                    AgentPosition::create([
                        'id_agent' => $user->id,
                        'id_position' => $request->position,
                        'date_debut_aff' => $request->date_debut_aff,
                        'date_fin_aff' => $request->filled('date_fin_aff') ? $request->date_fin_aff : null,
                    ]);
                }
            }
            
            DB::commit();

            // Log de l'activité
            Log::info('Position utilisateur mise à jour', [
                'updated_by' => Auth::id(),
                'user_id' => $user->id,
                'position_id' => $request->input('position'),
                'date_debut_aff' => $request->input('date_debut_aff'),
                'date_fin_aff' => $request->input('date_fin_aff')
            ]);
            
            return redirect()->route('users.index')
                ->with('success', 'Position mise à jour avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour de la position', [
                'updated_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la position : ' . $e->getMessage());
        }
    }

    /**
     * Get users by service
     */
    public function getByService($serviceId)
    {
        try {
            $users = User::where('id_service', $serviceId)->get();
            return response()->json($users);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs par service', [
                'service_id' => $serviceId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des utilisateurs'], 500);
        }
    }

    /**
     * Get users by role
     */
    public function getByRole($roleId)
    {
        try {
            $users = User::whereHas('roles', function($query) use ($roleId) {
                $query->where('roles.id', $roleId);
            })->get();
            return response()->json($users);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des utilisateurs par rôle', [
                'role_id' => $roleId,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des utilisateurs'], 500);
        }
    }

    /**
     * Change user password
     */
    public function changePassword(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
        ], [
            'current_password.required' => 'Le mot de passe actuel est requis.',
            'current_password.string' => 'Le mot de passe actuel doit être une chaîne de caractères.',
            'new_password.required' => 'Le nouveau mot de passe est requis.',
            'new_password.string' => 'Le nouveau mot de passe doit être une chaîne de caractères.',
            'new_password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'new_password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
            'new_password.regex' => 'Le mot de passe doit contenir au moins une minuscule, une majuscule, un chiffre et un caractère spécial.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = User::findOrFail($id);
            
            // Vérifier le mot de passe actuel
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->with('error', 'Le mot de passe actuel est incorrect.')
                    ->withInput();
            }
            
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
            
            // Log de l'activité
            Log::info('Mot de passe modifié', [
                'changed_by' => Auth::id(),
                'user_id' => $user->id
            ]);
            
            return redirect()->back()
                ->with('success', 'Mot de passe modifié avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur lors du changement de mot de passe', [
                'changed_by' => Auth::id(),
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors du changement de mot de passe : ' . $e->getMessage());
        }
    }

    /**
     * Export users to CSV
     */
    public function export(Request $request)
    {
        try {
            $query = User::with(['service', 'position', 'roles']);

            // Appliquer les mêmes filtres que pour l'index
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            if ($request->filled('service')) {
                $query->where('id_service', $request->service);
            }

            if ($request->filled('position')) {
                $query->where('id_position', $request->position);
            }

            if ($request->filled('role')) {
                $query->whereHas('roles', function($q) use ($request) {
                    $q->where('roles.id', $request->role);
                });
            }

            $users = $query->get();

            $filename = 'users_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($users) {
                $file = fopen('php://output', 'w');
                
                // En-têtes
                fputcsv($file, ['ID', 'Nom', 'Prénom', 'Email', 'Service', 'Position', 'Rôles', 'Créé le']);
                
                // Données
                foreach ($users as $user) {
                    $roles = $user->roles->pluck('nom')->implode(', ');
                    fputcsv($file, [
                        $user->id,
                        $user->nom,
                        $user->prenom,
                        $user->email,
                        $user->service ? $user->service->nom : '',
                        $user->position ? $user->position->nom : '',
                        $roles,
                        $user->created_at->format('d/m/Y H:i')
                    ]);
                }
                
                fclose($file);
            };

            // Log de l'activité
            Log::info('Export des utilisateurs', [
                'exported_by' => Auth::id(),
                'count' => $users->count()
            ]);

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'export des utilisateurs', [
                'exported_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'export : ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions (delete multiple users)
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete',
            'users' => 'required|array',
            'users.*' => 'exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('error', 'Action invalide.');
        }

        try {
            DB::beginTransaction();

            $users = User::whereIn('id', $request->users)->get();
            $deletedCount = 0;

            foreach ($users as $user) {
                // Empêcher la suppression de l'utilisateur connecté
                if ($user->id === Auth::id()) {
                    continue;
                }

                // Vérifier les contraintes
                if ($user->agentPositions()->count() > 0 || $user->courriers()->count() > 0) {
                    continue;
                }

                $user->roles()->detach();
                $user->delete();
                $deletedCount++;
            }

            DB::commit();

            // Log de l'activité
            Log::info('Action en masse sur les utilisateurs', [
                'action_by' => Auth::id(),
                'action' => $request->action,
                'users_count' => count($request->users),
                'deleted_count' => $deletedCount
            ]);

            return redirect()->route('users.index')
                ->with('success', "{$deletedCount} utilisateur(s) supprimé(s) avec succès !");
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
     * Afficher les permissions d'un utilisateur
     */
    public function showPermissions($userId)
    {
        try {
            $user = User::with(['roles.permissions', 'agentPositions.position.permissions'])->findOrFail($userId);
            $activePositions = $user->getActivePositions();
            
            return view('users.permissions', compact('user', 'activePositions'));
        } catch (\Exception $e) {
            return redirect()->route('users.index')
                ->with('error', 'Erreur lors de la récupération des permissions : ' . $e->getMessage());
        }
    }
}
