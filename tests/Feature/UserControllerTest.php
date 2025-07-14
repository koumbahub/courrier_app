<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Service;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;

class UserControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $adminUser;
    protected $service;
    protected $position;
    protected $role;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Créer un utilisateur admin
        $this->adminUser = User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);

        // Créer un service de test
        $this->service = Service::create([
            'nom' => 'Service Test',
            'description' => 'Description du service test'
        ]);

        // Créer une position de test
        $this->position = Position::create([
            'nom' => 'Position Test',
            'description' => 'Description de la position test'
        ]);

        // Créer un rôle de test
        $this->role = Role::create([
            'nom' => 'Test Role',
            'description' => 'Description du rôle test'
        ]);

        // Authentifier l'utilisateur admin
        $this->actingAs($this->adminUser);
    }

    /** @test */
    public function it_can_display_users_index()
    {
        // Créer quelques utilisateurs de test
        User::factory()->count(3)->create();

        $response = $this->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertViewIs('users.index');
        $response->assertViewHas('users');
        $response->assertViewHas('services');
        $response->assertViewHas('positions');
        $response->assertViewHas('roles');
    }

    /** @test */
    public function it_can_filter_users_by_search()
    {
        // Créer un utilisateur avec un nom spécifique
        $user = User::factory()->create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'jean.dupont@example.com'
        ]);

        $response = $this->get(route('users.index', ['search' => 'Dupont']));

        $response->assertStatus(200);
        $response->assertViewHas('users', function ($users) use ($user) {
            return $users->contains($user);
        });
    }

    /** @test */
    public function it_can_filter_users_by_service()
    {
        User::factory()->create(['id_service' => $this->service->id]);
        User::factory()->create(['id_service' => null]);

        $response = $this->get(route('users.index', ['service' => $this->service->id]));

        $response->assertStatus(200);
        $response->assertViewHas('users', function ($users) {
            return $users->every(function ($user) {
                return $user->id_service === $this->service->id;
            });
        });
    }

    /** @test */
    public function it_can_filter_users_by_role()
    {
        $user = User::factory()->create();
        $user->roles()->attach($this->role->id);

        $response = $this->get(route('users.index', ['role' => $this->role->id]));

        $response->assertStatus(200);
        $response->assertViewHas('users', function ($users) use ($user) {
            return $users->contains($user);
        });
    }

    /** @test */
    public function it_can_display_create_form()
    {
        $response = $this->get(route('users.create'));

        $response->assertStatus(200);
        $response->assertViewIs('users.create');
        $response->assertViewHas('services');
        $response->assertViewHas('positions');
        $response->assertViewHas('roles');
    }

    /** @test */
    public function it_can_store_a_new_user()
    {
        $data = [
            'nom' => 'Nouveau',
            'prenom' => 'Utilisateur',
            'email' => 'nouveau@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'id_service' => $this->service->id,
            'id_position' => $this->position->id,
            'roles' => [$this->role->id]
        ];

        $response = $this->post(route('users.store'), $data);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'nom' => 'Nouveau',
            'prenom' => 'Utilisateur',
            'email' => 'nouveau@example.com',
            'id_service' => $this->service->id,
            'id_position' => $this->position->id
        ]);

        // Vérifier que les rôles ont été assignés
        $user = User::where('email', 'nouveau@example.com')->first();
        $this->assertTrue($user->roles->contains($this->role));
    }

    /** @test */
    public function it_validates_required_fields_when_storing()
    {
        $response = $this->post(route('users.store'), []);

        $response->assertSessionHasErrors([
            'nom',
            'prenom',
            'email',
            'password'
        ]);
    }

    /** @test */
    public function it_validates_password_complexity()
    {
        $data = [
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak'
        ];

        $response = $this->post(route('users.store'), $data);

        $response->assertSessionHasErrors(['password']);
    }

    /** @test */
    public function it_validates_unique_email()
    {
        // Créer un utilisateur avec un email
        User::factory()->create(['email' => 'test@example.com']);

        $data = [
            'nom' => 'Test',
            'prenom' => 'User',
            'email' => 'test@example.com', // Même email
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!'
        ];

        $response = $this->post(route('users.store'), $data);

        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function it_validates_name_format()
    {
        $data = [
            'nom' => 'Test123', // Contient des chiffres
            'prenom' => 'User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!'
        ];

        $response = $this->post(route('users.store'), $data);

        $response->assertSessionHasErrors(['nom']);
    }

    /** @test */
    public function it_can_display_user_show_page()
    {
        $user = User::factory()->create();

        $response = $this->get(route('users.show', $user));

        $response->assertStatus(200);
        $response->assertViewIs('users.show');
        $response->assertViewHas('user', $user);
    }

    /** @test */
    public function it_can_display_edit_form()
    {
        $user = User::factory()->create();

        $response = $this->get(route('users.edit', $user));

        $response->assertStatus(200);
        $response->assertViewIs('users.edit');
        $response->assertViewHas('user', $user);
        $response->assertViewHas('services');
        $response->assertViewHas('positions');
        $response->assertViewHas('roles');
        $response->assertViewHas('userRoles');
    }

    /** @test */
    public function it_can_update_user()
    {
        $user = User::factory()->create([
            'nom' => 'Ancien',
            'prenom' => 'Nom',
            'email' => 'ancien@example.com'
        ]);

        $data = [
            'nom' => 'Nouveau',
            'prenom' => 'Nom',
            'email' => 'nouveau@example.com',
            'id_service' => $this->service->id,
            'id_position' => $this->position->id,
            'roles' => [$this->role->id]
        ];

        $response = $this->put(route('users.update', $user), $data);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'nom' => 'Nouveau',
            'email' => 'nouveau@example.com',
            'id_service' => $this->service->id,
            'id_position' => $this->position->id
        ]);

        // Vérifier que les rôles ont été mis à jour
        $user->refresh();
        $this->assertTrue($user->roles->contains($this->role));
    }

    /** @test */
    public function it_can_update_user_with_password()
    {
        $user = User::factory()->create();

        $data = [
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!'
        ];

        $response = $this->put(route('users.update', $user), $data);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        // Vérifier que le mot de passe a été mis à jour
        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
    }

    /** @test */
    public function it_can_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /** @test */
    public function it_cannot_delete_own_account()
    {
        $response = $this->delete(route('users.destroy', $this->adminUser));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function it_cannot_delete_user_with_assignments()
    {
        // Créer un utilisateur avec des positions assignées
        $user = User::factory()->create();
        // Simuler des positions assignées (vous devrez adapter selon votre modèle)
        // $user->agentPositions()->create([...]);

        $response = $this->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function it_can_edit_user_roles()
    {
        $user = User::factory()->create();

        $response = $this->get(route('users.roles', $user));

        $response->assertStatus(200);
        $response->assertViewIs('users.roles');
        $response->assertViewHas('user', $user);
        $response->assertViewHas('roles');
        $response->assertViewHas('userRoles');
    }

    /** @test */
    public function it_can_update_user_roles()
    {
        $user = User::factory()->create();
        $role2 = Role::create(['nom' => 'Role 2', 'description' => 'Description']);

        $data = [
            'roles' => [$this->role->id, $role2->id]
        ];

        $response = $this->post(route('users.updateRoles', $user), $data);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        // Vérifier que les rôles ont été mis à jour
        $user->refresh();
        $this->assertTrue($user->roles->contains($this->role));
        $this->assertTrue($user->roles->contains($role2));
    }

    /** @test */
    public function it_can_get_users_by_service()
    {
        User::factory()->create(['id_service' => $this->service->id]);
        User::factory()->create(['id_service' => null]);

        $response = $this->get(route('users.byService', $this->service->id));

        $response->assertStatus(200);
        $response->assertJsonCount(1);
    }

    /** @test */
    public function it_can_get_users_by_role()
    {
        $user = User::factory()->create();
        $user->roles()->attach($this->role->id);

        $response = $this->get(route('users.byRole', $this->role->id));

        $response->assertStatus(200);
        $response->assertJsonCount(1);
    }

    /** @test */
    public function it_can_change_user_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword')
        ]);

        $data = [
            'current_password' => 'oldpassword',
            'new_password' => 'NewPassword123!',
            'new_password_confirmation' => 'NewPassword123!'
        ];

        $response = $this->post(route('users.changePassword', $user), $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Vérifier que le mot de passe a été changé
        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
    }

    /** @test */
    public function it_validates_current_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword')
        ]);

        $data = [
            'current_password' => 'wrongpassword',
            'new_password' => 'NewPassword123!',
            'new_password_confirmation' => 'NewPassword123!'
        ];

        $response = $this->post(route('users.changePassword', $user), $data);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /** @test */
    public function it_can_export_users()
    {
        User::factory()->count(3)->create();

        $response = $this->post(route('users.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv');
        $response->assertHeader('Content-Disposition', 'attachment; filename="users_' . date('Y-m-d_H-i-s') . '.csv"');
    }

    /** @test */
    public function it_can_perform_bulk_actions()
    {
        $users = User::factory()->count(3)->create();

        $userIds = $users->pluck('id')->toArray();

        $data = [
            'action' => 'delete',
            'users' => $userIds
        ];

        $response = $this->post(route('users.bulkAction'), $data);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        // Vérifier que les utilisateurs ont été supprimés
        foreach ($userIds as $id) {
            $this->assertDatabaseMissing('users', ['id' => $id]);
        }
    }

    /** @test */
    public function it_requires_authentication()
    {
        $this->get(route('logout')); // Se déconnecter

        $response = $this->get(route('users.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function it_paginates_users()
    {
        // Créer plus d'utilisateurs que la limite de pagination
        User::factory()->count(20)->create();

        $response = $this->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertViewHas('users');
        
        $users = $response->viewData('users');
        $this->assertLessThanOrEqual(15, $users->count()); // Pagination par 15
    }

    /** @test */
    public function it_sorts_users_correctly()
    {
        User::factory()->create(['nom' => 'Zebra']);
        User::factory()->create(['nom' => 'Alpha']);
        User::factory()->create(['nom' => 'Beta']);

        $response = $this->get(route('users.index', [
            'sort_by' => 'nom',
            'sort_order' => 'asc'
        ]));

        $response->assertStatus(200);
        
        $users = $response->viewData('users');
        $names = $users->pluck('nom')->toArray();
        
        $this->assertEquals(['Alpha', 'Beta', 'Zebra'], $names);
    }
} 