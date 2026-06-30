<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    use HasFactory;

    protected $table = 'autores';

    protected $fillable = [
        'nombre',
        'apellido',
        'nacionalidad',
    ];

    // Un autor puede tener muchos libros (muchos a muchos)
    public function libros()
    {
        return $this->belongsToMany(Libro::class, 'autor_libro');
    }
}