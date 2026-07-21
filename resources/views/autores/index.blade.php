@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Gestion de Autores</h3>
        <button class="btn btn-success" onclick="nuevoAutor()">
            <i class="bi bi-plus-circle"></i> Nuevo Autor
        </button>
    </div>

    <div id="alerta" class="alert d-none" role="alert"></div>

    @include('autores.tabla')
    @include('autores.modal')
</div>
@endsection

@include('autores.scripts')