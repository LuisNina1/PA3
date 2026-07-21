<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Editorial;

class DashboardController extends Controller
{
    // Vista principal del dashboard
    public function index()
    {
        return view('dashboard');
    }

    // Modulo de libros
    public function libros()
    {
        return view('libros.index', [
            'editoriales' => Editorial::orderBy('nombre')->get(),
            'categorias'  => Categoria::orderBy('nombre')->get(),
        ]);
    }

    // Modulo de autores
    public function autores()
    {
        return view('autores.index');
    }

    // Modulo de editoriales
    public function editoriales()
    {
        return view('editoriales.index');
    }

    public function categorias()
    {
        return view('categorias.index');
    }
}