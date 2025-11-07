<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Receta extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'recetas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'calorias_porcion',
        'imagen',
        'tiempo_preparacion',
        'tiempo_coccion',
        'porciones',
        'dificultad',
        'tipo',
        'ingredientes',
        'pasos',
        'autor'
    ];

    // Desactivar timestamps
    public $timestamps = false;

    public function ingredientes()
    {
        return $this->embedsMany(Ingrediente::class, 'ingredientes');
    }

    // Relación con el usuario creador
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', '_id');
    }

    // 🔴 Scope: recetas que contienen ingredientes peligrosos para el usuario
    public function scopeContieneAlergenosPara($query, Usuario $usuario)
    {
        return $query->whereRaw([
            'ingredientes' => [
                '$elemMatch' => [
                    'nombre' => ['$in' => $usuario->getAlergias()]
                ]
            ]
        ]);
    }

    // 🟢 Scope: recetas seguras (sin ingredientes peligrosos)
    public function scopeSegurasPara($query, Usuario $usuario)
    {
        return $query->whereRaw([
            'ingredientes' => [
                '$not' => [
                    '$elemMatch' => [
                        'nombre' => ['$in' => $usuario->getAlergias()]
                    ]
                ]
            ]
        ]);
    }

    // 🔁 Métodos estáticos que usan los scopes correctamente
    public static function contieneAlergenosPara(Usuario $usuario)
    {
        return self::query()->contieneAlergenosPara($usuario);
    }

    public static function segurasPara(Usuario $usuario)
    {
        return self::query()->segurasPara($usuario);
    }
}
