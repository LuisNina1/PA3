<div class="modal fade" id="modalLibro" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formLibro" onsubmit="guardarLibro(event)">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalLibro">Nuevo Libro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="libro_id">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Titulo</label>
                            <input type="text" class="form-control" id="titulo" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ISBN</label>
                            <input type="text" class="form-control" id="isbn" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Año de publicacion</label>
                            <input type="number" class="form-control" id="anio_publicacion" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Numero de paginas</label>
                            <input type="number" class="form-control" id="num_paginas" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Editorial</label>
                            <select class="form-select" id="editorial_id" required>
                                <option value="">-- Seleccione --</option>
                                @foreach ($editoriales as $editorial)
                                    <option value="{{ $editorial->id }}">{{ $editorial->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Categoria</label>
                            <select class="form-select" id="categoria_id" required>
                                <option value="">-- Seleccione --</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="erroresLibro" class="alert alert-danger mt-3 d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>