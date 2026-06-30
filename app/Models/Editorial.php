<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Editorial extends Model
{
    use HasFactory;

    protected $table = 'editoriales';

    protected $fillable = [
        'nombre',
        'pais',
        'ciudad',
    ];

    // Una editorial tiene muchos libros
    public function libros()
    {
        return $this->hasMany(Libro::class);
    }

    // Una editorial tiene muchos prestamos a traves de sus libros (hasManyThrough)
    public function prestamos()
    {
        return $this->hasManyThrough(Prestamo::class, Libro::class);
    }
}