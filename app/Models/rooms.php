<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class rooms extends Model
{
    protected $table = 'rooms';

    protected $fillable = [
        'NUMBER_ROOM',
        'PRIX_PAR_NUIT',
        'ETAT',
        'TYPE_ROOM',
        'ID_CATEGORIE'
    ];

    public function categorie()
    {
        return $this->belongsTo(categories::class, 'ID_CATEGORIE');
    }
}