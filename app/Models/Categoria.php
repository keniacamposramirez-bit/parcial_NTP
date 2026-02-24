<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'icono',
        'estado'
    ];

    protected $casts = [
        'estado' => 'boolean'
    ];

    // Relación con productos (si la necesitas después)
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}