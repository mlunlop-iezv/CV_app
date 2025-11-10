@extends('template.base')

@section('title', $alumno->nombre . ' ' . $alumno->apellidos)

@section('scripts')
<script src="https://kit.fontawesome.com/ec3e7e2cc5.js" crossorigin="anonymous"></script>
@endsection

@section('content')

    <a href="{{ route('main.index') }}" class="btn-css btn-secondary-css" style="margin-bottom: 1.5rem;">
        &larr; Volver a la lista
    </a>

    <div class="cv-container">

        <aside class="cv-sidebar">
            
            @if($alumno->fotografia)
                <img src="{{ route('alumnos.foto', $alumno) }}" alt="Foto de {{ $alumno->nombre }}" class="cv-photo">
            @else
                <img src="{{ url('assets/img/default-avatar.png') }}" alt="Sin foto" class="cv-photo">
            @endif

            <h2 class="cv-name">{{ $alumno->nombre }} {{ $alumno->apellidos }}</h2>
            
            <h3 class="sidebar-heading">Datos Personales</h3>
            
            <ul class="contact-list">
                @if($alumno->correo)
                <li><i class="fas fa-envelope"></i> {{ $alumno->correo }}</li>
                @endif
                
                @if($alumno->telefono)
                <li><i class="fas fa-phone"></i> {{ $alumno->telefono }}</li>
                @endif

                @if($alumno->fecha_nacimiento)
                <li>
                    <i class="fas fa-birthday-cake"></i>
                    {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->format('d/m/Y') }}
                </li>
                @endif
                
                @if($alumno->nota_media)
                <li>
                    <i class="fas fa-graduation-cap"></i>
                    Nota media: {{ number_format($alumno->nota_media, 2) }}
                </li>
                @endif
            </ul>
        </aside>

        <main class="cv-main">

            <section class="cv-section">
                <h3><i class="fas fa-briefcase"></i> Experiencia Profesional</h3>
                <div class="cv-section-content">
                    @if($alumno->experiencia)
                        {!! nl2br(e($alumno->experiencia)) !!}
                    @else
                        <p class="text-muted">No se ha registrado experiencia profesional.</p>
                    @endif
                </div>
            </section>

            <section class="cv-section">
                <h3><i class="fas fa-user-graduate"></i> Formación</h3>
                <div class="cv-section-content">
                    @if($alumno->formacion)
                        {!! nl2br(e($alumno->formacion)) !!}
                    @else
                        <p class="text-muted">No se ha registrado formación.</p>
                    @endif
                </div>
            </section>

            <section class="cv-section">
                <h3><i class="fas fa-cogs"></i> Habilidades</h3>
                <div class="cv-section-content">
                    @if($alumno->habilidades)
                        {!! nl2br(e($alumno->habilidades)) !!}
                    @else
                        <p class="text-muted">No se han registrado habilidades.</p>
                    @endif
                </div>
            </section>

        </main>

    </div> 

@endsection