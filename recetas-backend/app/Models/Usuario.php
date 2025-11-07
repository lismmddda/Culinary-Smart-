<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Usuario.php
class Usuario extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'email', 'password', 'personas'];

    public function recetas() {
        return $this->hasMany(Receta::class);
    }

    public function recetasGuardadas() {
        return $this->hasMany(RecetaGuardada::class);
    }

    public function alergias() {
        return $this->hasMany(Alergia::class);
    }
}

