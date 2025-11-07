<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    protected $fillable = ['titulo', 'descripcion', 'calorias', 'usuario_id'];

    public function ingredientes() {
        return $this->belongsToMany(Ingrediente::class, 'ingrediente_receta')
                    ->withPivot('cantidad', 'unidad');
    }

    public function usuario() {
        return $this->belongsTo(Usuario::class);
    }
}
