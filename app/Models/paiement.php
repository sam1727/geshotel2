<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Paiement extends Model
{
    protected $fillable = ['id_client','mode_paiement', 'date_paiement', 'montant_paiement'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_pay');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

}