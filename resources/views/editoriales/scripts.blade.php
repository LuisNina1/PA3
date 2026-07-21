@push('scripts')
<script>
    const API_EDITORIALES = '/api/editoriales';
    let modalEditorial;

    document.addEventListener('DOMContentLoaded', () => {
        modalEditorial = new bootstrap.Modal(document.getElementById('modalEditorial'));
        listarEditoriales();
    });

    function aviso(mensaje, tipo = 'success') {
        const a = document.getElementById('alerta');
        a.className = 'alert alert-' + tipo;
        a.textContent = mensaje;
        setTimeout(() => a.classList.add('d-none'), 3000);
    }

    async function listarEditoriales() {
        const res = await fetch(API_EDITORIALES, { headers: { 'Accept': 'application/json' } });
        const editoriales = await res.json();
        const tbody = document.getElementById('tbody-editoriales');

        if (!editoriales.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Sin registros</td></tr>';
            return;
        }

        tbody.innerHTML = editoriales.map(e => `
            <tr>
                <td>${e.id}</td>
                <td>${e.nombre}</td>
                <td>${e.pais}</td>
                <td>${e.ciudad}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning" onclick="editarEditorial(${e.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarEditorial(${e.id})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    function nuevaEditorial() {
        document.getElementById('formEditorial').reset();
        document.getElementById('editorial_id').value = '';
        document.getElementById('tituloModalEditorial').textContent = 'Nueva Editorial';
        document.getElementById('erroresEditorial').classList.add('d-none');
        modalEditorial.show();
    }

    async function editarEditorial(id) {
        const res = await fetch(`${API_EDITORIALES}/${id}`, { headers: { 'Accept': 'application/json' } });
        const e = await res.json();

        document.getElementById('editorial_id').value = e.id;
        document.getElementById('nombre').value       = e.nombre;
        document.getElementById('pais').value         = e.pais;
        document.getElementById('ciudad').value       = e.ciudad;

        document.getElementById('tituloModalEditorial').textContent = 'Editar Editorial';
        document.getElementById('erroresEditorial').classList.add('d-none');
        modalEditorial.show();
    }

    async function guardarEditorial(ev) {
        ev.preventDefault();

        const id = document.getElementById('editorial_id').value;
        const datos = {
            nombre: document.getElementById('nombre').value,
            pais:   document.getElementById('pais').value,
            ciudad: document.getElementById('ciudad').value,
        };

        const res = await fetch(id ? `${API_EDITORIALES}/${id}` : API_EDITORIALES, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.status === 422) {
            const err = await res.json();
            const caja = document.getElementById('erroresEditorial');
            caja.innerHTML = Object.values(err.errors).flat().join('<br>');
            caja.classList.remove('d-none');
            return;
        }

        modalEditorial.hide();
        listarEditoriales();
        aviso(id ? 'Editorial actualizada correctamente' : 'Editorial registrada correctamente');
    }

    async function eliminarEditorial(id) {
        if (!confirm('¿Desea eliminar esta editorial?')) return;
        await fetch(`${API_EDITORIALES}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
        listarEditoriales();
        aviso('Editorial eliminada correctamente', 'warning');
    }
</script>
@endpush