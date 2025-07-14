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

class CourrierAssigned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $courrier;
    public $assignedBy;
    public $assignedTo;

    /**
     * Create a new event instance.
     */
    public function __construct(Courrier $courrier, User $assignedBy, User $assignedTo)
    {
        $this->courrier = $courrier;
        $this->assignedBy = $assignedBy;
        $this->assignedTo = $assignedTo;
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
            new PrivateChannel('notifications.' . $this->assignedTo->id),
            new PrivateChannel('notifications.' . $this->assignedBy->id),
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
            'assigned_by' => $this->assignedBy->nom . ' ' . $this->assignedBy->prenom,
            'assigned_to' => $this->assignedTo->nom . ' ' . $this->assignedTo->prenom,
            'assigned_at' => now()->format('d/m/Y H:i'),
            'message' => 'Courrier ' . $this->courrier->reference . ' assigné à ' . $this->assignedTo->nom . ' ' . $this->assignedTo->prenom,
            'type_notification' => 'courrier_assigned'
        ];
    }

    /**
     * Get the broadcast event name.
     */
    public function broadcastAs(): string
    {
        return 'courrier.assigned';
    }
} 