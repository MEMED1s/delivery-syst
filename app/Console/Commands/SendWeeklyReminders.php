<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\WeeklyClientReminder;
use App\Models\User;

class SendWeeklyReminders extends Command
{
    protected $signature = 'clients:send-reminders';
    protected $description = 'Envoie les rappels hebdomadaires à tous les clients actifs';

    public function handle()
    {
        $this->info('Début de l\'envoi des rappels hebdomadaires...');
        
        $clients = User::where('role', 'client')->where('status', 'active')->get();
        
        if ($clients->isEmpty()) {
            $this->warn('Aucun client actif trouvé.');
            return Command::SUCCESS;
        }
        
        $this->info("Envoi des rappels à {$clients->count()} clients...");
        
        $successCount = 0;
        $errorCount = 0;
        
        foreach ($clients as $client) {
            try {
                Mail::to($client->email)->send(new WeeklyClientReminder($client));
                $this->line("✓ Email envoyé à {$client->email}");
                $successCount++;
            } catch (\Exception $e) {
                $this->error("✗ Erreur pour {$client->email}: " . $e->getMessage());
                $errorCount++;
            }
        }
        
        $this->newLine();
        $this->info("Résumé : {$successCount} emails envoyés avec succès, {$errorCount} erreurs");
        
        return Command::SUCCESS;
    }
}
