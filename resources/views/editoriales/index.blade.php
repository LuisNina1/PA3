@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Gestion de Editoriales</h3>
        <button class="btn btn-danger" onclick="nuevaEditorial()">
            <i class="bi bi-plus-circle"></i> Nueva Editorial
        </button>
    </div>

    <div id="alerta" class="alert d-none" role="alert"></div>

    @include('editoriales.tabla')
    @include('editoriales.modal')
</div>
@endsection

@include('editoriales.scripts')