<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Courrier;
use App\Events\CourrierCreated;
use App\Events\CourrierUpdated;
use App\Events\CourrierAssigned;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

class EventsTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $courrier;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com'
        ]);

        $this->courrier = Courrier::factory()->create([
            'reference' => 'CR-2024-001',
            'objet' => 'Test courrier',
            'type' => 'arrive',
            'statut' => 'arrive'
        ]);
    }

    /** @test */
    public function courrier_created_event_has_correct_data()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $this->assertEquals($this->courrier, $event->courrier);
        $this->assertEquals($this->user, $event->user);
    }

    /** @test */
    public function courrier_created_event_broadcasts_correct_data()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $broadcastData = $event->broadcastWith();

        $this->assertEquals($this->courrier->id, $broadcastData['id']);
        $this->assertEquals($this->courrier->reference, $broadcastData['reference']);
        $this->assertEquals($this->courrier->objet, $broadcastData['objet']);
        $this->assertEquals($this->courrier->type, $broadcastData['type']);
        $this->assertEquals($this->courrier->statut, $broadcastData['statut']);
        $this->assertEquals($this->user->nom . ' ' . $this->user->prenom, $broadcastData['created_by']);
        $this->assertEquals('courrier_created', $broadcastData['type_notification']);
    }

    /** @test */
    public function courrier_created_event_broadcasts_on_correct_channels()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $channels = $event->broadcastOn();

        $this->assertCount(2, $channels);
        $this->assertEquals('courriers', $channels[0]->name);
        $this->assertEquals('notifications.' . $this->user->id, $channels[1]->name);
    }

    /** @test */
    public function courrier_created_event_has_correct_broadcast_name()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $this->assertEquals('courrier.created', $event->broadcastAs());
    }

    /** @test */
    public function courrier_updated_event_has_correct_data()
    {
        $changes = ['statut' => 'traite'];
        $event = new CourrierUpdated($this->courrier, $this->user, $changes);

        $this->assertEquals($this->courrier, $event->courrier);
        $this->assertEquals($this->user, $event->user);
        $this->assertEquals($changes, $event->changes);
    }

    /** @test */
    public function courrier_updated_event_broadcasts_correct_data()
    {
        $changes = ['statut' => 'traite'];
        $event = new CourrierUpdated($this->courrier, $this->user, $changes);

        $broadcastData = $event->broadcastWith();

        $this->assertEquals($this->courrier->id, $broadcastData['id']);
        $this->assertEquals($this->courrier->reference, $broadcastData['reference']);
        $this->assertEquals($this->courrier->objet, $broadcastData['objet']);
        $this->assertEquals($this->courrier->type, $broadcastData['type']);
        $this->assertEquals($this->courrier->statut, $broadcastData['statut']);
        $this->assertEquals($this->user->nom . ' ' . $this->user->prenom, $broadcastData['updated_by']);
        $this->assertEquals($changes, $broadcastData['changes']);
        $this->assertEquals('courrier_updated', $broadcastData['type_notification']);
    }

    /** @test */
    public function courrier_updated_event_broadcasts_on_correct_channels()
    {
        $changes = ['statut' => 'traite'];
        $event = new CourrierUpdated($this->courrier, $this->user, $changes);

        $channels = $event->broadcastOn();

        $this->assertCount(2, $channels);
        $this->assertEquals('courriers', $channels[0]->name);
        $this->assertEquals('notifications.' . $this->user->id, $channels[1]->name);
    }

    /** @test */
    public function courrier_updated_event_has_correct_broadcast_name()
    {
        $changes = ['statut' => 'traite'];
        $event = new CourrierUpdated($this->courrier, $this->user, $changes);

        $this->assertEquals('courrier.updated', $event->broadcastAs());
    }

    /** @test */
    public function courrier_assigned_event_has_correct_data()
    {
        $assignedTo = User::factory()->create([
            'nom' => 'Assigned',
            'prenom' => 'User'
        ]);

        $event = new CourrierAssigned($this->courrier, $this->user, $assignedTo);

        $this->assertEquals($this->courrier, $event->courrier);
        $this->assertEquals($this->user, $event->assignedBy);
        $this->assertEquals($assignedTo, $event->assignedTo);
    }

    /** @test */
    public function courrier_assigned_event_broadcasts_correct_data()
    {
        $assignedTo = User::factory()->create([
            'nom' => 'Assigned',
            'prenom' => 'User'
        ]);

        $event = new CourrierAssigned($this->courrier, $this->user, $assignedTo);

        $broadcastData = $event->broadcastWith();

        $this->assertEquals($this->courrier->id, $broadcastData['id']);
        $this->assertEquals($this->courrier->reference, $broadcastData['reference']);
        $this->assertEquals($this->courrier->objet, $broadcastData['objet']);
        $this->assertEquals($this->user->nom . ' ' . $this->user->prenom, $broadcastData['assigned_by']);
        $this->assertEquals($assignedTo->nom . ' ' . $assignedTo->prenom, $broadcastData['assigned_to']);
        $this->assertEquals('courrier_assigned', $broadcastData['type_notification']);
    }

    /** @test */
    public function courrier_assigned_event_broadcasts_on_correct_channels()
    {
        $assignedTo = User::factory()->create([
            'nom' => 'Assigned',
            'prenom' => 'User'
        ]);

        $event = new CourrierAssigned($this->courrier, $this->user, $assignedTo);

        $channels = $event->broadcastOn();

        $this->assertCount(3, $channels);
        $this->assertEquals('courriers', $channels[0]->name);
        $this->assertEquals('notifications.' . $assignedTo->id, $channels[1]->name);
        $this->assertEquals('notifications.' . $this->user->id, $channels[2]->name);
    }

    /** @test */
    public function courrier_assigned_event_has_correct_broadcast_name()
    {
        $assignedTo = User::factory()->create([
            'nom' => 'Assigned',
            'prenom' => 'User'
        ]);

        $event = new CourrierAssigned($this->courrier, $this->user, $assignedTo);

        $this->assertEquals('courrier.assigned', $event->broadcastAs());
    }

    /** @test */
    public function events_implement_should_broadcast_interface()
    {
        $this->assertInstanceOf(
            \Illuminate\Contracts\Broadcasting\ShouldBroadcast::class,
            new CourrierCreated($this->courrier, $this->user)
        );

        $this->assertInstanceOf(
            \Illuminate\Contracts\Broadcasting\ShouldBroadcast::class,
            new CourrierUpdated($this->courrier, $this->user, [])
        );

        $assignedTo = User::factory()->create();
        $this->assertInstanceOf(
            \Illuminate\Contracts\Broadcasting\ShouldBroadcast::class,
            new CourrierAssigned($this->courrier, $this->user, $assignedTo)
        );
    }

    /** @test */
    public function events_use_correct_traits()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $this->assertTrue(method_exists($event, 'broadcastOn'));
        $this->assertTrue(method_exists($event, 'broadcastWith'));
        $this->assertTrue(method_exists($event, 'broadcastAs'));
    }

    /** @test */
    public function courrier_created_event_message_is_correct()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $broadcastData = $event->broadcastWith();

        $expectedMessage = 'Nouveau courrier créé : ' . $this->courrier->reference;
        $this->assertEquals($expectedMessage, $broadcastData['message']);
    }

    /** @test */
    public function courrier_updated_event_message_is_correct()
    {
        $event = new CourrierUpdated($this->courrier, $this->user, []);

        $broadcastData = $event->broadcastWith();

        $expectedMessage = 'Courrier mis à jour : ' . $this->courrier->reference;
        $this->assertEquals($expectedMessage, $broadcastData['message']);
    }

    /** @test */
    public function courrier_assigned_event_message_is_correct()
    {
        $assignedTo = User::factory()->create([
            'nom' => 'Assigned',
            'prenom' => 'User'
        ]);

        $event = new CourrierAssigned($this->courrier, $this->user, $assignedTo);

        $broadcastData = $event->broadcastWith();

        $expectedMessage = 'Courrier ' . $this->courrier->reference . ' assigné à ' . $assignedTo->nom . ' ' . $assignedTo->prenom;
        $this->assertEquals($expectedMessage, $broadcastData['message']);
    }

    /** @test */
    public function events_serialize_correctly()
    {
        $event = new CourrierCreated($this->courrier, $this->user);

        $serialized = serialize($event);
        $unserialized = unserialize($serialized);

        $this->assertEquals($event->courrier->id, $unserialized->courrier->id);
        $this->assertEquals($event->user->id, $unserialized->user->id);
    }
} 