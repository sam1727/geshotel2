<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class reservation extends Model
{
    protected $fillable = ['date_Arrive', 'date_Depart','id_room','id_client', 'id_pay'];
    
    public function rooms()
    {
        return $this->belongsTo(rooms::class, 'id_room');
    }
    public function client()
    {
        return $this->belongsTo(client::class, 'id_client');
    }

    public function paiement()
    {
        return $this->belongsTo(paiement::class, 'id_pay');
    }

   
}

