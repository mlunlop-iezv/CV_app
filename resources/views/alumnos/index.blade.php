@extends('template.base')

@section('title', 'Lista de CVs')

@section('content')

    <div id="deleteModal" class="modal-css">
        <div class="modal-content">
            <span class="modal-close" id="modal-btn-close">&times;</span>
            <h3>Confirmar Eliminación</h3>
            <p>¿Estás seguro de que quieres eliminar permanentemente a 
               <strong id="modal-alumno-nombre" style="color: #c82333;"></strong>?
            </p>
            <p>Esta acción no se puede deshacer.</p>
            
            <div class="modal-footer">
                <button type="button" id="modal-btn-cancel" class="btn-css btn-secondary-css">Cancelar</button>
                
                <form id="form-delete" action="" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-css btn-danger-css">Sí, eliminar</button>
                </form>
            </div>
        </div>
    </div>


    <div class="page-header">
        <h2>Lista de Alumnos</h2>
        <a href="{{ route('alumnos.create') }}" class="btn-css btn-primary-css">Añadir Nuevo CV</a>
    </div>
    <hr>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            
            <tbody>
                @forelse ($alumnos as $alumno)
                    <tr>
                        <td>
                            @if($alumno->fotografia)
                                <img src="{{ route('alumnos.foto', $alumno) }}" alt="Foto" class="table-avatar">
                            @else
                                <img src="{{ url('assets/img/default-avatar.png') }}" alt="Sin foto" class="table-avatar default-avatar">
                            @endif
                        </td>
                        
                        <td>{{ $alumno->nombre }} {{ $alumno->apellidos }}</td>
                        
                        <td>{{ $alumno->correo }}</td>
                        
                        <td class="action-buttons">
                            <a href="{{ route('alumnos.show', $alumno->id) }}" class="btn-css btn-success-css">Ver</a>
                            
                            <a href="{{ route('alumnos.edit', $alumno->id) }}" class="btn-css btn-secondary-css">Editar</a>
                            
                            <button type="button" 
                                class="btn-css btn-danger-css btn-delete" 
                                data-nombre="{{ $alumno->nombre }} {{ $alumno->apellidos }}"
                                data-action="{{ route('alumnos.destroy', $alumno->id) }}">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay alumnos registrados todavía.</td>
                    </tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3">Número total de alumnos:</th>
                    <th>{{ $alumnos->count() }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
    
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('deleteModal');
        const modalAlumnoNombre = document.getElementById('modal-alumno-nombre');
        const deleteForm = document.getElementById('form-delete');
        const btnClose = document.getElementById('modal-btn-close');
        const btnCancel = document.getElementById('modal-btn-cancel');
        const deleteButtons = document.querySelectorAll('.btn-delete');

        function abrirModal(e) {
            const nombre = e.target.getAttribute('data-nombre');
            const actionUrl = e.target.getAttribute('data-action');

            modalAlumnoNombre.textContent = nombre;
            deleteForm.setAttribute('action', actionUrl);

            modal.style.display = 'block';
        }

        function cerrarModal() {
            modal.style.display = 'none';
        }

        deleteButtons.forEach(button => {
            button.addEventListener('click', abrirModal);
        });

        btnClose.addEventListener('click', cerrarModal);
        btnCancel.addEventListener('click', cerrarModal);

        window.addEventListener('click', function (e) {
            if (e.target == modal) {
                cerrarModal();
            }
        });
    });
</script>
@endsection