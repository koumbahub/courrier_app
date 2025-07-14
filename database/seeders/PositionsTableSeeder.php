<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionsTableSeeder extends Seeder
{
    public function run()
    {
        $positions = [
            'DPB',
            'DA',
            'SP/DPB',
            'SP/DA',
            'CT',
            'Chef de division',
            'Agent sectoriel',
            'SP/Division',
            'Agent BC',
            'BAF',
        ];

        foreach ($positions as $nom) {
            DB::table('positions')->insert([
                'nom' => $nom,
                'date_debut_creat' => now(),
                'date_fin_creat' => null,
                'id_service' => 1, 
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
} 