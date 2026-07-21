@push('scripts')
<script>
    const API_LIBROS = '/api/libros';
    let modalLibro;

    document.addEventListener('DOMContentLoaded', () => {
        modalLibro = new bootstrap.Modal(document.getElementById('modalLibro'));
        listarLibros();
    });

    function aviso(mensaje, tipo = 'success') {
        const a = document.getElementById('alerta');
        a.className = 'alert alert-' + tipo;
        a.textContent = mensaje;
        setTimeout(() => a.classList.add('d-none'), 3000);
    }

    // GET /api/libros  -> index
    async function listarLibros() {
        const res = await fetch(API_LIBROS, { headers: { 'Accept': 'application/json' } });
        const libros = await res.json();
        const tbody = document.getElementById('tbody-libros');

        if (!libros.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Sin registros</td></tr>';
            return;
        }

        tbody.innerHTML = libros.map(l => `
            <tr>
                <td>${l.id}</td>
                <td>${l.titulo}</td>
                <td>${l.isbn}</td>
                <td>${l.anio_publicacion}</td>
                <td>${l.num_paginas}</td>
                <td>${l.editorial ? l.editorial.nombre : '-'}</td>
                <td>${l.categoria ? l.categoria.nombre : '-'}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning" onclick="editarLibro(${l.id})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarLibro(${l.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function nuevoLibro() {
        document.getElementById('formLibro').reset();
        document.getElementById('libro_id').value = '';
        document.getElementById('tituloModalLibro').textContent = 'Nuevo Libro';
        document.getElementById('erroresLibro').classList.add('d-none');
        modalLibro.show();
    }

    // GET /api/libros/{id} -> show
    async function editarLibro(id) {
        const res = await fetch(`${API_LIBROS}/${id}`, { headers: { 'Accept': 'application/json' } });
        const l = await res.json();

        document.getElementById('libro_id').value        = l.id;
        document.getElementById('titulo').value          = l.titulo;
        document.getElementById('isbn').value            = l.isbn;
        document.getElementById('anio_publicacion').value= l.anio_publicacion;
        document.getElementById('num_paginas').value     = l.num_paginas;
        document.getElementById('editorial_id').value    = l.editorial_id;
        document.getElementById('categoria_id').value    = l.categoria_id;

        document.getElementById('tituloModalLibro').textContent = 'Editar Libro';
        document.getElementById('erroresLibro').classList.add('d-none');
        modalLibro.show();
    }

    // POST /api/libros (store)  |  PUT /api/libros/{id} (update)
    async function guardarLibro(e) {
        e.preventDefault();

        const id = document.getElementById('libro_id').value;
        const datos = {
            titulo:           document.getElementById('titulo').value,
            isbn:             document.getElementById('isbn').value,
            anio_publicacion: document.getElementById('anio_publicacion').value,
            num_paginas:      document.getElementById('num_paginas').value,
            editorial_id:     document.getElementById('editorial_id').value,
            categoria_id:     document.getElementById('categoria_id').value,
        };

        const res = await fetch(id ? `${API_LIBROS}/${id}` : API_LIBROS, {
            method: id ? 'PUT' : 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify(datos)
        });

        if (res.status === 422) {
            const err = await res.json();
            const caja = document.getElementById('erroresLibro');
            caja.innerHTML = Object.values(err.errors).flat().join('<br>');
            caja.classList.remove('d-none');
            return;
        }

        modalLibro.hide();
        listarLibros();
        aviso(id ? 'Libro actualizado correctamente' : 'Libro registrado correctamente');
    }

    // DELETE /api/libros/{id} -> destroy
    async function eliminarLibro(id) {
        if (!confirm('¿Desea eliminar este libro?')) return;

        await fetch(`${API_LIBROS}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' }
        });

        listarLibros();
        aviso('Libro eliminado correctamente', 'warning');
    }
</script>
@endpush