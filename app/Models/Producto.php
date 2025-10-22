<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Importa la clase de la relación

class Producto extends Model
{
    use HasFactory;
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'iva',
        'stock',
        'precio',
    ];

    //crea la realción muchos a uno
    public function categoria(): BelongsTo
    {
        // El nombre del modelo padre es Categoria, y la FK es 'categoria_id'
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
