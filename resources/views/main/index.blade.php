@extends('template.base')

@section('title', 'Lista de CVs')

@section('content')
    <div class="page-header">
        <h2>Perfiles de Alumnos</h2>
    </div>
    <hr>

    <div class="card-grid">
        @forelse($alumnos as $alumno)
            <div class="cv-card">
                
                <div class="cv-card-image" 
                    @if($alumno->fotografia)
                        style="background-image: url('{{ route('alumnos.foto', $alumno) }}')"
                    @else
                        style="background-image: url('{{ url('assets/img/default-avatar.png') }}'); background-color: #eee;"
                    @endif
                >
                    <h3>{{ $alumno->nombre }} {{ $alumno->apellidos }}</h3>
                </div>

                <div class="cv-card-body">
                    <p class="card-text-css">
                        <strong>Correo:</strong> {{ $alumno->correo }}
                    </p>
                    
                    <div class="button-group">
                        <a href="{{ route('alumnos.show', $alumno->id) }}" class="btn-css btn-secondary-css">Ver</a>
                        
                        <a href="{{ route('alumnos.edit', $alumno->id) }}" class="btn-css btn-secondary-css">Editar</a>
                        
                        <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="btn-css btn-danger-css" 
                                onclick="return confirm('¿Estás seguro de que quieres eliminar a {{ $alumno->nombre }}?');">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-success" style="grid-column: 1 / -1;">
                <p>Aún no hay perfiles de alumnos creados. ¡<a href="{{ route('alumnos.create') }}">Crea el primero</a>!</p>
            </div>
        @endforelse
    </div>
@endsection