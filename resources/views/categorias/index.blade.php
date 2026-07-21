@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Gestion de Categorias</h3>
        <button class="btn btn-warning" onclick="nuevaCategoria()">
            <i class="bi bi-plus-circle"></i> Nueva Categoria
        </button>
    </div>

    <div id="alerta" class="alert d-none" role="alert"></div>

    @include('categorias.tabla')
    @include('categorias.modal')
</div>
@endsection

@include('categorias.scripts')