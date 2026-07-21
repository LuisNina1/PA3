<div class="modal fade" id="modalEditorial" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditorial" onsubmit="guardarEditorial(event)">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalEditorial">Nueva Editorial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editorial_id">

                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pais</label>
                        <input type="text" class="form-control" id="pais" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ciudad</label>
                        <input type="text" class="form-control" id="ciudad" required>
                    </div>

                    <div id="erroresEditorial" class="alert alert-danger d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>