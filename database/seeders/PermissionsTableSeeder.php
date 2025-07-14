<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Permissions pour les courriers
            'courrier.voir',
            'courrier.creer',
            'courrier.modifier',
            'courrier.supprimer',
            'courrier.assigner',
            'courrier.changer_statut',
            'courrier.exporter',
            
            // Permissions pour les utilisateurs
            'utilisateur.voir',
            'utilisateur.creer',
            'utilisateur.modifier',
            'utilisateur.supprimer',
            'utilisateur.gestion_roles',
            'utilisateur.gestion_positions',
            
            // Permissions pour les services
            'service.voir',
            'service.creer',
            'service.modifier',
            'service.supprimer',
            
            // Permissions pour les positions
            'position.voir',
            'position.creer',
            'position.modifier',
            'position.supprimer',
            'position.gestion_permissions',
            
            // Permissions pour les notifications
            'notification.voir',
            'notification.creer',
            'notification.modifier',
            'notification.supprimer',
            
            // Permissions pour l'archivage
            'archivage.voir',
            'archivage.restaurer',
            'archivage.supprimer',
            
            // Permissions pour les rapports
            'rapport.voir',
            'rapport.exporter',
            
            // Permissions administratives
            'admin.systeme',
            'admin.configuration',
        ];
        foreach ($permissions as $nom) {
            DB::table('permissions')->insert([
                'nom' => $nom,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
} 