<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exemplaire_materiels extends Model
{
    public function materiel()
    {
        return $this->belongsTo(Materiels::class, 'idMat');
    }

    public function sourcefinancement()
    {
        return $this->belongsTo(SourceFinancement::class, 'idSourceFinancement');
    }

    public function domaine()
    {
        return $this->belongsTo(Domaines::class, 'idDom');
    }

    //---------------------------------------------------------------
    // Exemplaire_materiels.php
    public function emprunts()
    {
        return $this->belongsToMany(Emprunts::class, 'emprunts_exemplaires', 'idExemplaireMat', 'idEmpruntMat');
    }

}