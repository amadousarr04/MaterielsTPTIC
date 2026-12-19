<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $fillable = [
        'nomCat',
    ];

    public function materiels()
    {
        return $this->hasMany(Materiels::class, 'idCat');
    }
}
