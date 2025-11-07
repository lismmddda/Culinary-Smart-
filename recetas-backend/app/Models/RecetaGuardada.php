<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaGuardada extends Model
{
    use HasFactory;

    protected $fillable = ['usuario_id', 'receta_id'];

    public function usuario() {
        return $this->belongsTo(Usuario::class);
    }

    public function receta() {
        return $this->belongsTo(Receta::class);
    }
}

