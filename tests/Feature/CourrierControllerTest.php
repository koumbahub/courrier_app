<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Courrier;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Event;

class CourrierControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer un utilisateur de test
        $this->user = User::factory()->create([
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        // Créer un service de test
        $this->service = Service::create([
            'nom' => 'Service Test',
            'description' => 'Description du service test'
        ]);

        // Authentifier l'utilisateur
        $this->actingAs($this->user);
    }

    /** @test */
    public function it_can_display_courriers_index()
    {
        // Créer quelques courriers de test
        Courrier::factory()->count(3)->create();

        $response = $this->get(route('courriers.index'));

        $response->assertStatus(200);
        $response->assertViewIs('courriers.index');
        $response->assertViewHas('courriers');
        $response->assertViewHas('agents');
        $response->assertViewHas('services');
        $response->assertViewHas('statuts');
    }

    /** @test */
    public function it_can_filter_courriers_by_search()
    {
        // Créer un courrier avec une référence spécifique
        $courrier = Courrier::factory()->create([
            'reference' => 'CR-2024-001',
            'objet' => 'Test courrier'
        ]);

        $response = $this->get(route('courriers.index', ['search' => 'CR-2024-001']));

        $response->assertStatus(200);
        $response->assertViewHas('courriers', function ($courriers) use ($courrier) {
            return $courriers->contains($courrier);
        });
    }

    /** @test */
    public function it_can_filter_courriers_by_type()
    {
        Courrier::factory()->create(['type' => 'arrive']);
        Courrier::factory()->create(['type' => 'depart']);

        $response = $this->get(route('courriers.index', ['type' => 'arrive']));

        $response->assertStatus(200);
        $response->assertViewHas('courriers', function ($courriers) {
            return $courriers->every(function ($courrier) {
                return $courrier->type === 'arrive';
            });
        });
    }

    /** @test */
    public function it_can_filter_courriers_by_statut()
    {
        Courrier::factory()->create(['statut' => 'arrive']);
        Courrier::factory()->create(['statut' => 'traite']);

        $response = $this->get(route('courriers.index', ['statut' => 'arrive']));

        $response->assertStatus(200);
        $response->assertViewHas('courriers', function ($courriers) {
            return $courriers->every(function ($courrier) {
                return $courrier->statut === 'arrive';
            });
        });
    }

    /** @test */
    public function it_can_display_create_form()
    {
        $response = $this->get(route('courriers.create'));

        $response->assertStatus(200);
        $response->assertViewIs('courriers.create');
        $response->assertViewHas('agents');
        $response->assertViewHas('services');
    }

    /** @test */
    public function it_can_store_a_new_courrier()
    {
        Event::fake();

        $data = [
            'reference' => 'CR-2024-001',
            'objet' => 'Test courrier',
            'type' => 'arrive',
            'statut' => 'arrive',
            'date_reception' => now()->format('Y-m-d'),
            'id_service' => $this->service->id,
            'description' => 'Description du courrier'
        ];

        $response = $this->post(route('courriers.store'), $data);

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('courriers', [
            'reference' => 'CR-2024-001',
            'objet' => 'Test courrier',
            'type' => 'arrive',
            'statut' => 'arrive'
        ]);

        Event::assertDispatched(\App\Events\CourrierCreated::class);
    }

    /** @test */
    public function it_can_store_courrier_with_pdf_file()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $data = [
            'reference' => 'CR-2024-002',
            'objet' => 'Test courrier avec PDF',
            'type' => 'arrive',
            'statut' => 'arrive',
            'fichier_pdf' => $file
        ];

        $response = $this->post(route('courriers.store'), $data);

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('courriers', [
            'reference' => 'CR-2024-002',
            'objet' => 'Test courrier avec PDF'
        ]);

        // Vérifier que le fichier a été stocké
        $courrier = Courrier::where('reference', 'CR-2024-002')->first();
        Storage::disk('public')->assertExists($courrier->fichier_pdf);
    }

    /** @test */
    public function it_validates_required_fields_when_storing()
    {
        $response = $this->post(route('courriers.store'), []);

        $response->assertSessionHasErrors([
            'reference',
            'objet',
            'type',
            'statut'
        ]);
    }

    /** @test */
    public function it_validates_unique_reference()
    {
        // Créer un courrier avec une référence
        Courrier::factory()->create(['reference' => 'CR-2024-001']);

        $data = [
            'reference' => 'CR-2024-001', // Même référence
            'objet' => 'Test courrier',
            'type' => 'arrive',
            'statut' => 'arrive'
        ];

        $response = $this->post(route('courriers.store'), $data);

        $response->assertSessionHasErrors(['reference']);
    }

    /** @test */
    public function it_validates_file_type()
    {
        $file = UploadedFile::fake()->create('document.txt', 100, 'text/plain');

        $data = [
            'reference' => 'CR-2024-003',
            'objet' => 'Test courrier',
            'type' => 'arrive',
            'statut' => 'arrive',
            'fichier_pdf' => $file
        ];

        $response = $this->post(route('courriers.store'), $data);

        $response->assertSessionHasErrors(['fichier_pdf']);
    }

    /** @test */
    public function it_can_display_courrier_show_page()
    {
        $courrier = Courrier::factory()->create();

        $response = $this->get(route('courriers.show', $courrier));

        $response->assertStatus(200);
        $response->assertViewIs('courriers.show');
        $response->assertViewHas('courrier', $courrier);
    }

    /** @test */
    public function it_can_display_edit_form()
    {
        $courrier = Courrier::factory()->create();

        $response = $this->get(route('courriers.edit', $courrier));

        $response->assertStatus(200);
        $response->assertViewIs('courriers.edit');
        $response->assertViewHas('courrier', $courrier);
        $response->assertViewHas('agents');
        $response->assertViewHas('services');
    }

    /** @test */
    public function it_can_update_courrier()
    {
        Event::fake();

        $courrier = Courrier::factory()->create([
            'reference' => 'CR-2024-001',
            'objet' => 'Ancien objet'
        ]);

        $data = [
            'reference' => 'CR-2024-001',
            'objet' => 'Nouvel objet',
            'type' => 'depart',
            'statut' => 'traite',
            'id_service' => $this->service->id
        ];

        $response = $this->put(route('courriers.update', $courrier), $data);

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('courriers', [
            'id' => $courrier->id,
            'objet' => 'Nouvel objet',
            'type' => 'depart',
            'statut' => 'traite'
        ]);

        Event::assertDispatched(\App\Events\CourrierUpdated::class);
    }

    /** @test */
    public function it_can_update_courrier_with_new_pdf()
    {
        Storage::fake('public');

        $courrier = Courrier::factory()->create([
            'fichier_pdf' => 'courriers/old_document.pdf'
        ]);

        $file = UploadedFile::fake()->create('new_document.pdf', 100, 'application/pdf');

        $data = [
            'reference' => $courrier->reference,
            'objet' => $courrier->objet,
            'type' => $courrier->type,
            'statut' => $courrier->statut,
            'fichier_pdf' => $file
        ];

        $response = $this->put(route('courriers.update', $courrier), $data);

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        // Vérifier que le nouveau fichier a été stocké
        $courrier->refresh();
        Storage::disk('public')->assertExists($courrier->fichier_pdf);
    }

    /** @test */
    public function it_can_delete_courrier()
    {
        Storage::fake('public');

        $courrier = Courrier::factory()->create([
            'fichier_pdf' => 'courriers/document.pdf'
        ]);

        $response = $this->delete(route('courriers.destroy', $courrier));

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('courriers', ['id' => $courrier->id]);
    }

    /** @test */
    public function it_can_export_courriers_to_csv()
    {
        Courrier::factory()->count(3)->create();

        $response = $this->post(route('courriers.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv');
        $response->assertHeader('Content-Disposition', 'attachment; filename="courriers_' . date('Y-m-d_H-i-s') . '.csv"');
    }

    /** @test */
    public function it_can_perform_bulk_actions()
    {
        $courriers = Courrier::factory()->count(3)->create();

        $courrierIds = $courriers->pluck('id')->toArray();

        $data = [
            'action' => 'delete',
            'courriers' => $courrierIds
        ];

        $response = $this->post(route('courriers.bulkAction'), $data);

        $response->assertRedirect(route('courriers.index'));
        $response->assertSessionHas('success');

        // Vérifier que les courriers ont été supprimés
        foreach ($courrierIds as $id) {
            $this->assertDatabaseMissing('courriers', ['id' => $id]);
        }
    }

    /** @test */
    public function it_requires_authentication()
    {
        $this->get(route('logout')); // Se déconnecter

        $response = $this->get(route('courriers.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function it_can_assign_courrier_to_agent()
    {
        Event::fake();

        $courrier = Courrier::factory()->create();
        $agent = User::factory()->create();

        $data = [
            'agent_id' => $agent->id
        ];

        $response = $this->post(route('courriers.assign', $courrier), $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('courriers', [
            'id' => $courrier->id,
            'id_agent' => $agent->id
        ]);

        Event::assertDispatched(\App\Events\CourrierAssigned::class);
    }

    /** @test */
    public function it_can_change_courrier_status()
    {
        $courrier = Courrier::factory()->create(['statut' => 'arrive']);

        $data = [
            'statut' => 'traite'
        ];

        $response = $this->post(route('courriers.changeStatus', $courrier), $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('courriers', [
            'id' => $courrier->id,
            'statut' => 'traite'
        ]);
    }

    /** @test */
    public function it_can_apply_workflow_transition()
    {
        $courrier = Courrier::factory()->create(['statut' => 'arrive']);

        $data = [
            'transition' => 'impute_division'
        ];

        $response = $this->post(route('courriers.transition', $courrier), $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    /** @test */
    public function it_handles_invalid_workflow_transition()
    {
        $courrier = Courrier::factory()->create(['statut' => 'arrive']);

        $data = [
            'transition' => 'invalid_transition'
        ];

        $response = $this->post(route('courriers.transition', $courrier), $data);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /** @test */
    public function it_paginates_courriers()
    {
        // Créer plus de courriers que la limite de pagination
        Courrier::factory()->count(20)->create();

        $response = $this->get(route('courriers.index'));

        $response->assertStatus(200);
        $response->assertViewHas('courriers');
        
        $courriers = $response->viewData('courriers');
        $this->assertLessThanOrEqual(15, $courriers->count()); // Pagination par 15
    }

    /** @test */
    public function it_sorts_courriers_correctly()
    {
        Courrier::factory()->create(['reference' => 'CR-2024-003']);
        Courrier::factory()->create(['reference' => 'CR-2024-001']);
        Courrier::factory()->create(['reference' => 'CR-2024-002']);

        $response = $this->get(route('courriers.index', [
            'sort_by' => 'reference',
            'sort_order' => 'asc'
        ]));

        $response->assertStatus(200);
        
        $courriers = $response->viewData('courriers');
        $references = $courriers->pluck('reference')->toArray();
        
        $this->assertEquals(['CR-2024-001', 'CR-2024-002', 'CR-2024-003'], $references);
    }
} 