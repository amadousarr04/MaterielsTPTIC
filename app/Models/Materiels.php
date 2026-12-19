<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiels extends Model
{
    protected $fillable = [
        'nom',
        'quantite',
        'dateEnregistrement',
        'sourceFinancement',
        'photo',
        'idCat',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categories::class, 'idCat');
    }

    public function exemplaire_materiels()
    {
        return $this->hasMany(Exemplaire_materiels::class, 'idMat');
    }
}