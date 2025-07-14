<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Courrier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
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
            $query = Notification::with(['courrier', 'user'])
                ->where('user_id', Auth::id());

            // Filtrage par statut (lu/non lu)
            if ($request->filled('status')) {
                if ($request->status === 'unread') {
                    $query->whereNull('read_at');
                } elseif ($request->status === 'read') {
                    $query->whereNotNull('read_at');
                }
            }

            // Tri
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $notifications = $query->paginate(20);
            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->count();

            // Log de l'activité
            Log::info('Notifications consultées', [
                'user_id' => Auth::id(),
                'filters' => $request->all()
            ]);

            return view('notifications.index', compact('notifications', 'unreadCount'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des notifications', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la récupération des notifications : ' . $e->getMessage());
        }
    }

    /**
     * Get notifications for API (AJAX)
     */
    public function getNotifications(Request $request)
    {
        try {
            $query = Notification::with(['courrier'])
                ->where('user_id', Auth::id());

            // Limiter aux notifications non lues si demandé
            if ($request->boolean('unread_only')) {
                $query->whereNull('read_at');
            }

            $notifications = $query->orderBy('created_at', 'desc')
                ->limit(50)
                ->get();

            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->count();

            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des notifications API', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des notifications'], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request, $id = null)
    {
        try {
            if ($id) {
                // Marquer une notification spécifique comme lue
                $notification = Notification::where('user_id', Auth::id())
                    ->findOrFail($id);
                $notification->update(['read_at' => now()]);
            } else {
                // Marquer toutes les notifications comme lues
                Notification::where('user_id', Auth::id())
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }

            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->count();

            Log::info('Notification marquée comme lue', [
                'user_id' => Auth::id(),
                'notification_id' => $id
            ]);

            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors du marquage de notification', [
                'user_id' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors du marquage de la notification'], 500);
        }
    }

    /**
     * Delete notification
     */
    public function delete(Request $request, $id = null)
    {
        try {
            if ($id) {
                // Supprimer une notification spécifique
                $notification = Notification::where('user_id', Auth::id())
                    ->findOrFail($id);
                $notification->delete();
            } else {
                // Supprimer toutes les notifications lues
                Notification::where('user_id', Auth::id())
                    ->whereNotNull('read_at')
                    ->delete();
            }

            $unreadCount = Notification::where('user_id', Auth::id())
                ->whereNull('read_at')
                ->count();

            Log::info('Notification supprimée', [
                'user_id' => Auth::id(),
                'notification_id' => $id
            ]);

            return response()->json([
                'success' => true,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de notification', [
                'user_id' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la suppression de la notification'], 500);
        }
    }

    /**
     * Get notification statistics
     */
    public function getStats()
    {
        try {
            $stats = [
                'total' => Notification::where('user_id', Auth::id())->count(),
                'unread' => Notification::where('user_id', Auth::id())->whereNull('read_at')->count(),
                'read' => Notification::where('user_id', Auth::id())->whereNotNull('read_at')->count(),
                'by_type' => Notification::where('user_id', Auth::id())
                    ->selectRaw('type, count(*) as count')
                    ->groupBy('type')
                    ->pluck('count', 'type')
                    ->toArray(),
                'recent' => Notification::where('user_id', Auth::id())
                    ->where('created_at', '>=', now()->subDays(7))
                    ->count()
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des statistiques', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la récupération des statistiques'], 500);
        }
    }

    /**
     * Create a notification manually (for testing)
     */
    public function createNotification(Request $request)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:500',
                'type' => 'required|in:info,warning,error,success',
                'courrier_id' => 'nullable|exists:courriers,id',
                'user_id' => 'nullable|exists:users,id'
            ]);

            $notification = Notification::create([
                'message' => $request->message,
                'type' => $request->type,
                'courrier_id' => $request->courrier_id,
                'user_id' => $request->user_id ?: Auth::id(),
            ]);

            Log::info('Notification créée manuellement', [
                'created_by' => Auth::id(),
                'notification_id' => $notification->id,
                'message' => $notification->message
            ]);

            return response()->json([
                'success' => true,
                'notification' => $notification->load('courrier')
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de notification', [
                'created_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return response()->json(['error' => 'Erreur lors de la création de la notification'], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courriers = Courrier::all();
        return view('notifications.create', compact('courriers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'type' => 'required|in:info,warning,error,success',
            'courrier_id' => 'nullable|exists:courriers,id',
        ]);

        try {
        $notification = Notification::create([
            'message' => $request->message,
            'type' => $request->type,
            'courrier_id' => $request->courrier_id ?: null,
                'user_id' => Auth::id(),
            ]);

            Log::info('Notification créée', [
                'created_by' => Auth::id(),
                'notification_id' => $notification->id
        ]);

        return redirect()->route('notifications.index')->with('success', 'Notification créée avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de notification', [
                'created_by' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la notification : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $notification = Notification::with(['courrier', 'user'])
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            // Marquer comme lue si ce n'est pas déjà fait
            if (!$notification->read_at) {
                $notification->update(['read_at' => now()]);
            }

        return view('notifications.show', compact('notification'));
        } catch (\Exception $e) {
            Log::error('Erreur lors de la consultation de notification', [
                'user_id' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('notifications.index')
                ->with('error', 'Notification non trouvée.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $courriers = Courrier::all();
        return view('notifications.edit', compact('notification', 'courriers'));
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement du formulaire d\'édition', [
                'user_id' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('notifications.index')
                ->with('error', 'Notification non trouvée.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
            
            $request->validate([
                'message' => 'required|string|max:500',
                'type' => 'required|in:info,warning,error,success',
                'courrier_id' => 'nullable|exists:courriers,id',
            ]);

        $notification->update($request->all());

            Log::info('Notification mise à jour', [
                'updated_by' => Auth::id(),
                'notification_id' => $notification->id
            ]);

        return redirect()->route('notifications.index')->with('success', 'Notification mise à jour !');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour de notification', [
                'updated_by' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour de la notification : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->delete();

            Log::info('Notification supprimée', [
                'deleted_by' => Auth::id(),
                'notification_id' => $notification->id
            ]);

        return redirect()->route('notifications.index')->with('success', 'Notification supprimée !');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de notification', [
                'deleted_by' => Auth::id(),
                'notification_id' => $id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('notifications.index')
                ->with('error', 'Erreur lors de la suppression de la notification : ' . $e->getMessage());
        }
    }
}
