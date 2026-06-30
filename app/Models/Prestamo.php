<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'libro_id',
        'user_id',
        'fecha_prestamo',
        'fecha_devolucion',
        'estado',
    ];

    // Un prestamo pertenece a un libro
    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }

    // Un prestamo pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}