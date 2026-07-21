@push('scripts')
<script>
    const API_CATEGORIAS = '/api/categorias';
    let modalCategoria;

    document.addEventListener('DOMContentLoaded', () => {
        modalCategoria = new bootstrap.Modal(document.getElementById('modalCategoria'));
        listarCategorias();
    });

    function aviso(mensaje, tipo = 'success') {
        const a = document.getElementById('alerta');
        a.className = 'alert alert-' + tipo;
        a.textContent = mensaje;
        setTimeout(() => a.classList.add('d-none'), 3000);
    }

    // GET /api/categorias -> index
    async function listarCategorias() {
        const res = await fetch(API_CATEGORIAS, { headers: { 'Accept': 'application/json' } });
        const categorias = await res.json();
        const tbody = document.getElementById('tbody-categorias');

        if (!categorias.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Sin registros</td></tr>';
            return;
        }

        tbody.innerHTML = categorias.map(c => `
            <tr>
                <td>${c.id}</td>
                <td>${c.nombre}</td>
                <td>${c.descripcion ?? '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning" onclick="editarCategoria(${c.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarCategoria(${c.id})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    function nuevaCategoria() {
        document.getElementById('formCategoria').reset();
        document.getElementById('categoria_id').value = '';
        document.getElementById('tituloModalCategoria').textContent = 'Nueva Categoria';
        document.getElementById('erroresCategoria').classList.add('d-none');
        modalCategoria.show();
    }

    // GET /api/categorias/{id} -> show
    async function editarCategoria(id) {
        const res = await fetch(`${API_CATEGORIAS}/${id}`, { headers: { 'Accept': 'application/json' } });
        const c = await res.json();

        document.getElementById('categoria_id').value = c.id;
        document.getElementById('nombre').value       = c.nombre;
        document.getElementById('descripcion').value  = c.descripcion ?? '';

        document.getElementById('tituloModalCategoria').textContent = 'Editar Categoria';
        document.getElementById('erroresCategoria').classList.add('d-none');
        modalCategoria.show();
    }

    // POST /api/categorias | PUT /api/categorias/{id}
    async function guardarCategoria(e) {
        e.preventDefault();

        const id = document.getElementById('categoria_id').value;
        const datos = {
            nombre:      document.getElementById('nombre').value,
            descripcion: document.getElementById('descripcion').value,
        };

        const res = await fetch(id ? `${API_CATEGORIAS}/${id}` : API_CATEGORIAS, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.status === 422) {
            const err = await res.json();
            const caja = document.getElementById('erroresCategoria');
            caja.innerHTML = Object.values(err.errors).flat().join('<br>');
            caja.classList.remove('d-none');
            return;
        }

        modalCategoria.hide();
        listarCategorias();
        aviso(id ? 'Categoria actualizada correctamente' : 'Categoria registrada correctamente');
    }

    // DELETE /api/categorias/{id}
    async function eliminarCategoria(id) {
        if (!confirm('¿Desea eliminar esta categoria?')) return;
        await fetch(`${API_CATEGORIAS}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
        listarCategorias();
        aviso('Categoria eliminada correctamente', 'warning');
    }
</script>
@endpush