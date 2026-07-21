@push('scripts')
<script>
    const API_AUTORES = '/api/autores';
    let modalAutor;

    document.addEventListener('DOMContentLoaded', () => {
        modalAutor = new bootstrap.Modal(document.getElementById('modalAutor'));
        listarAutores();
    });

    function aviso(mensaje, tipo = 'success') {
        const a = document.getElementById('alerta');
        a.className = 'alert alert-' + tipo;
        a.textContent = mensaje;
        setTimeout(() => a.classList.add('d-none'), 3000);
    }

    async function listarAutores() {
        const res = await fetch(API_AUTORES, { headers: { 'Accept': 'application/json' } });
        const autores = await res.json();
        const tbody = document.getElementById('tbody-autores');

        if (!autores.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Sin registros</td></tr>';
            return;
        }

        tbody.innerHTML = autores.map(a => `
            <tr>
                <td>${a.id}</td>
                <td>${a.nombre}</td>
                <td>${a.apellido}</td>
                <td>${a.nacionalidad}</td>
                <td><span class="badge bg-secondary">${a.libros ? a.libros.length : 0}</span></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning" onclick="editarAutor(${a.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarAutor(${a.id})"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `).join('');
    }

    function nuevoAutor() {
        document.getElementById('formAutor').reset();
        document.getElementById('autor_id').value = '';
        document.getElementById('tituloModalAutor').textContent = 'Nuevo Autor';
        document.getElementById('erroresAutor').classList.add('d-none');
        modalAutor.show();
    }

    async function editarAutor(id) {
        const res = await fetch(`${API_AUTORES}/${id}`, { headers: { 'Accept': 'application/json' } });
        const a = await res.json();

        document.getElementById('autor_id').value      = a.id;
        document.getElementById('nombre').value        = a.nombre;
        document.getElementById('apellido').value      = a.apellido;
        document.getElementById('nacionalidad').value  = a.nacionalidad;

        document.getElementById('tituloModalAutor').textContent = 'Editar Autor';
        document.getElementById('erroresAutor').classList.add('d-none');
        modalAutor.show();
    }

    async function guardarAutor(e) {
        e.preventDefault();

        const id = document.getElementById('autor_id').value;
        const datos = {
            nombre:       document.getElementById('nombre').value,
            apellido:     document.getElementById('apellido').value,
            nacionalidad: document.getElementById('nacionalidad').value,
        };

        const res = await fetch(id ? `${API_AUTORES}/${id}` : API_AUTORES, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.status === 422) {
            const err = await res.json();
            const caja = document.getElementById('erroresAutor');
            caja.innerHTML = Object.values(err.errors).flat().join('<br>');
            caja.classList.remove('d-none');
            return;
        }

        modalAutor.hide();
        listarAutores();
        aviso(id ? 'Autor actualizado correctamente' : 'Autor registrado correctamente');
    }

    async function eliminarAutor(id) {
        if (!confirm('¿Desea eliminar este autor?')) return;
        await fetch(`${API_AUTORES}/${id}`, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
        listarAutores();
        aviso('Autor eliminado correctamente', 'warning');
    }
</script>
@endpush