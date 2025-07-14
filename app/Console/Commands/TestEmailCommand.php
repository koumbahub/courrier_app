<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\CourrierStatusChangedNotification;
use App\Models\Courrier;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email sending';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if ($email) {
            $user = User::where('email', $email)->first();
            if (!$user) {
                $this->error("Utilisateur avec l'email {$email} non trouvé.");
                return 1;
            }
        } else {
            $user = User::first();
            if (!$user) {
                $this->error("Aucun utilisateur trouvé dans la base de données.");
                return 1;
            }
        }

        // Créer un courrier de test
        $courrier = Courrier::first();
        if (!$courrier) {
            $this->error("Aucun courrier trouvé dans la base de données.");
            return 1;
        }

        $this->info("Envoi d'un email de test à : {$user->email}");
        
        try {
            $user->notify(new CourrierStatusChangedNotification($courrier, 'arrive', 'impute_division'));
            $this->info("Email envoyé avec succès !");
            $this->info("Vérifiez Mailpit à l'adresse : http://localhost:8025");
        } catch (\Exception $e) {
            $this->error("Erreur lors de l'envoi de l'email : " . $e->getMessage());
            return 1;
        }

        return 0;
    }
} 