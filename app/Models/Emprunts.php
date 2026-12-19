<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprunts extends Model
{

    public function exemplaires()
{
    return $this->belongsToMany(Exemplaire_materiels::class, 'emprunts_exemplaires');
}

public function utilisateur()
    {
        return $this->belongsTo(User::class, 'idUtilisateur');
    }


}