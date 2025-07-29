<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'client_id',
        'livreur_id',
        'status',
        'tracking_code',
        'details',
        'description',
        'address',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
    public function livreur()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }
}
