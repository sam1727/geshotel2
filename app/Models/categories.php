<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class categories extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'NOM',
        'DESCRIPTION',
        'PRIX',
    ];

    public function rooms()
    {
        return $this->hasMany(rooms::class, 'ID_CATEGORIE');
    }
}