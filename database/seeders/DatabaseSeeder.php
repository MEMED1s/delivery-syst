<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        // Créer un admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer des livreurs
        User::create([
            'name' => 'Livreur 1',
            'email' => 'livreur1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'livreur',
        ]);

        User::create([
            'name' => 'Livreur 2',
            'email' => 'livreur2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'livreur',
        ]);

        // Créer des clients
        User::create([
            'name' => 'Client 1',
            'email' => 'client1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        User::create([
            'name' => 'Client 2',
            'email' => 'client2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        // Créer quelques commandes de test
        $clients = User::where('role', 'client')->get();
        $livreurs = User::where('role', 'livreur')->get();

        foreach ($clients as $client) {
            // Commandes en attente
            Order::create([
                'client_id' => $client->id,
                'livreur_id' => null,
                'status' => 'en_attente',
                'tracking_code' => 'TRK' . strtoupper(uniqid()),
                'description' => 'Livraison de colis',
                'address' => '123 Rue de la Paix, Paris',
                'details' => 'Colis fragile, manipuler avec précaution',
            ]);


            Order::create([
                'client_id' => $client->id,
                'livreur_id' => $livreurs->first()->id,
                'status' => 'en_cours',
                'tracking_code' => 'TRK' . strtoupper(uniqid()),
                'description' => 'Livraison express',
                'address' => '456 Avenue des Champs, Lyon',
                'details' => 'Livraison urgente avant 18h',
            ]);
        }
    }
}
