<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'isbn',
        'anio_publicacion',
        'num_paginas',
        'editorial_id',
        'categoria_id',
    ];

    // Un libro pertenece a una editorial
    public function editorial()
    {
        return $this->belongsTo(Editorial::class);
    }

    // Un libro pertenece a una categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Un libro puede tener muchos autores (muchos a muchos)
    public function autores()
    {
        return $this->belongsToMany(Autor::class, 'autor_libro');
    }

    // Un libro puede tener muchos prestamos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}