<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importa la clase de la relación

class Categoria extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    //Crea la relación de uno a muchos
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }

}
