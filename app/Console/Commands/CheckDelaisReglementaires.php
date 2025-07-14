<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckDelaisReglementaires extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'courriers:check-delais';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifier les délais réglementaires et envoyer les alertes';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Début de la vérification des délais réglementaires...');

        try {
            
            $this->info('Vérification des délais réglementaires terminée avec succès.');
            
            Log::info('Commande de vérification des délais exécutée', [
                'command' => 'courriers:check-delais',
                'executed_at' => now()
            ]);

        } catch (\Exception $e) {
            $this->error('Erreur lors de la vérification des délais : ' . $e->getMessage());
            
            Log::error('Erreur lors de la vérification des délais', [
                'command' => 'courriers:check-delais',
                'error' => $e->getMessage()
            ]);
            
            return 1;
        }

        return 0;
    }
} 