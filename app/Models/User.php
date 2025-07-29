<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relations pour les commandes
    public function clientOrders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }

    public function livreurOrders()
    {
        return $this->hasMany(Order::class, 'livreur_id');
    }

    // Méthodes utilitaires
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isLivreur()
    {
        return $this->role === 'livreur';
    }

    protected function redirectTo()
    {
        $role = Auth::user()->role;
        return match ($role) {
            'admin' => '/admin/dashboard',
            'client' => '/client/dashboard',
            'livreur' => '/livreur/dashboard',
            default => '/home',
        };
    }
}
