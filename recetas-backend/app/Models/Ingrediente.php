<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'calorias', 'descripcion'];

    public function recetas() {
        return $this->belongsToMany(Receta::class, 'ingrediente_receta');
    }

    public function alergias() {
        return $this->hasMany(Alergia::class);
    }
}

