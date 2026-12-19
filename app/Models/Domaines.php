<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domaines extends Model
{
    public function materiels()
    {
        return $this->hasMany(Exemplaire_materiels::class, 'idDom');
    }
}
