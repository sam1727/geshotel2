<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'prenom', 'email', 'phone', 'address'];

    public function reservations()
    {
        return $this->hasMany(reservation::class, 'id_client');
    }
}
