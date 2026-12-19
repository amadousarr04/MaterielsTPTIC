<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterielSuggeres extends Model
{
    protected $fillable = [
        'nomMateriel',
    'idUtilisateur',
    ];
}