<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SourceFinancement extends Model
{
    use HasFactory;

    protected $fillable = [
        'Libelle',
    ];


    public function exemplaire_materiels()
    {
        return $this->hasMany(Exemplaire_materiels::class, 'idSourceFinancement');
    }
}