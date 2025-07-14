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

class CourrierCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $courrier;
    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(Courrier $courrier, User $user)
    {
        $this->courrier = $courrier;
        $this->user = $user;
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
            'created_by' => $this->user->nom . ' ' . $this->user->prenom,
            'created_at' => $this->courrier->created_at->format('d/m/Y H:i'),
            'message' => 'Nouveau courrier créé : ' . $this->courrier->reference,
            'type_notification' => 'courrier_created'
        ];
    }

    /**
     * Get the broadcast event name.
     */
    public function broadcastAs(): string
    {
        return 'courrier.created';
    }
} 