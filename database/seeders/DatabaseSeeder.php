<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // Créer l'utilisateur administrateur
        $user = \App\Models\User::create([
            'nom' => 'DIALLO',
            'prenom' => 'Koumba',
            'password' => bcrypt("123mdp"),
            'email' => "koumbadiallo564@gmail.com",
        ]);

        // Assigner le rôle administrateur via la table de liaison
        $adminRole = \App\Models\Role::where('nom', 'administrateur')->first();
        if ($adminRole) {
            $user->roles()->attach($adminRole->id);
        }
        // Call seeders in the correct order
        $this->call([
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
        ]);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
