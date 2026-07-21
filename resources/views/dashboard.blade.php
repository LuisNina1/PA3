@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard - Sistema de Biblioteca</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-book fs-1 text-primary"></i>
                    <h5 class="card-title mt-2">Libros</h5>
                    <p class="card-text text-muted">Gestion del catalogo de libros.</p>
                    <a href="{{ route('dashboard.libros') }}" class="btn btn-primary">Ingresar</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-lines-fill fs-1 text-success"></i>
                    <h5 class="card-title mt-2">Autores</h5>
                    <p class="card-text text-muted">Gestion de autores registrados.</p>
                    <a href="{{ route('dashboard.autores') }}" class="btn btn-success">Ingresar</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-building fs-1 text-danger"></i>
                    <h5 class="card-title mt-2">Editoriales</h5>
                    <p class="card-text text-muted">Gestion de editoriales.</p>
                    <a href="{{ route('dashboard.editoriales') }}" class="btn btn-danger">Ingresar</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-tags fs-1 text-warning"></i>
                    <h5 class="card-title mt-2">Categorias</h5>
                    <p class="card-text text-muted">Gestion de categorias de libros.</p>
                    <a href="{{ route('dashboard.categorias') }}" class="btn btn-warning">Ingresar</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection