<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Courrier;
use App\Models\User;

class CourrierUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $courrier;
    public $user;
    public $changes;

    /**
     * Create a new event instance.
     */
    public function __construct(Courrier $courrier, User $user, array $changes = [])
    {
        $this->courrier = $courrier;
        $this->user = $user;
        $this->changes = $changes;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('courriers'),
            new PrivateChannel('notifications.' . $this->user->id),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->courrier->id,
            'reference' => $this->courrier->reference,
            'objet' => $this->courrier->objet,
            'type' => $this->courrier->type,
            'statut' => $this->courrier->statut,
            'updated_by' => $this->user->nom . ' ' . $this->user->prenom,
            'updated_at' => $this->courrier->updated_at->format('d/m/Y H:i'),
            'changes' => $this->changes,
            'message' => 'Courrier mis à jour : ' . $this->courrier->reference,
            'type_notification' => 'courrier_updated'
        ];
    }

    /**
     * Get the broadcast event name.
     */
    public function broadcastAs(): string
    {
        return 'courrier.updated';
    }
} 