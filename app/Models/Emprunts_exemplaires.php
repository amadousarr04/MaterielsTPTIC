<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprunts_exemplaires extends Model
{
    protected $fillable = [
        'idExemplaireMat',
        'idEmpruntMat',
    ];

    use HasFactory;

    protected $table = 'emprunts_exemplaires';

    // Définissez la relation avec le modèle User
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'idUtilisateur');
    }

    // Définissez la relation avec le modèle Exemplaire_materiels
    public function exemplaireMateriel()
    {
        return $this->belongsTo(Exemplaire_materiels::class, 'idExemplaireMat');
    }


    // Emprunts.php
    public function exemplaires()
    {
        return $this->belongsToMany(Exemplaire_materiels::class, 'emprunts_exemplaires', 'idEmpruntMat', 'idExemplaireMat');
    }
    //---------------------------------------------------------------
}