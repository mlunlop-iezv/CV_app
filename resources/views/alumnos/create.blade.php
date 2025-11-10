@extends('template.base')

{{-- Esto cambia el título de la pestaña del navegador --}}
@section('title', 'Crear Nuevo CV')

@section('content')
    <h2>Crear Nuevo Perfil de Alumno</h2>
    <hr>

    {{-- 
      Bloque para mostrar ERRORES DE VALIDACIÓN.
      Esto es mucho mejor que el @error('generico') porque
      mostrará TODOS los errores del controlador (ej: "El nombre es obligatorio", "El email ya existe").
    --}}
    @if($errors->any())
        <div class="alert alert-error validation-errors">
            <strong>Por favor, corrige los siguientes errores:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 
      Usamos nuestras nuevas clases CSS puras.
      El 'action', 'method' y 'enctype' son vitales.
    --}}
    <form class="cv-form" action="{{ route('alumnos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf {{-- Token de seguridad OBLIGATORIO --}}

        <fieldset>
            <legend>Datos Personales</legend>

            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input class="form-input" id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" required>
            </div>
            
            <div class="form-group">
                <label for="apellidos">Apellidos:</label>
                <input class="form-input" id="apellidos" type="text" name="apellidos" value="{{ old('apellidos') }}" required>
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input class="form-input" id="correo" type="email" name="correo" value="{{ old('correo') }}" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input class="form-input" id="telefono" type="tel" name="telefono" value="{{ old('telefono') }}">
            </div>
            
            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input class="form-input" id="fecha_nacimiento" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
            </div>
            
            <div class="form-group">
                <label>Fotografía (Max. 2MB):</label>
                
                <div id="drop-zone" class="drop-zone-css">
                    <span class="drop-zone-text">Arrastra y suelta una imagen aquí, o haz clic para seleccionar</span>
                    
                    <input class="form-input" id="fotografia" type="file" name="fotografia" accept="image/*" style="display: none;">
                    
                    <div id="image-preview" class="drop-zone-preview"></div>
                </div>
            </div>

        </fieldset>

        <fieldset>
            <legend>Perfil Académico y Profesional</legend>

            <div class="form-group">
                <label for="nota_media">Nota Media (0.00 - 10.00):</label>
                <input class="form-input" id="nota_media" type="number" name="nota_media" step="0.01" min="0" max="10" value="{{ old('nota_media') }}">
            </div>

            <div class="form-group">
                <label for="experiencia">Experiencia:</label>
                <textarea class="form-textarea" id="experiencia" name="experiencia" rows="5">{{ old('experiencia') }}</textarea>
            </div>

            <div class="form-group">
                <label for="formacion">Formación:</label>
                <textarea class="form-textarea" id="formacion" name="formacion" rows="5">{{ old('formacion') }}</textarea>
            </div>

            <div class="form-group">
                <label for="habilidades">Habilidades:</label>
                <textarea class="form-textarea" id="habilidades" name="habilidades" rows="5">{{ old('habilidades') }}</textarea>
            </div>
        </fieldset>

        <div class="form-group">
            <button class="btn-css btn-primary-css" type="submit">Guardar Alumno</button>
            <a href="{{ route('alumnos.index') }}" class="btn-css btn-secondary-css">Cancelar</a>
        </div>
    </form>
    
@endsection
@section('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('fotografia');
        const previewContainer = document.getElementById('image-preview');
        const dropZoneText = dropZone.querySelector('.drop-zone-text');
        
        const currentPreview = document.getElementById('current-photo-preview');

        dropZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                handleFile(fileInput.files[0]);
            }
        });

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');

            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                handleFile(fileInput.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.type.startsWith('image/')) {
                previewContainer.innerHTML = '<p style="color: red;">¡Archivo no válido! Sube solo imágenes.</p>';
                fileInput.value = ''; 
                return;
            }

            const reader = new FileReader();
            
            reader.onload = () => {
                const img = document.createElement('img');
                img.src = reader.result;
                
                previewContainer.innerHTML = '';
                previewContainer.appendChild(img);

                dropZoneText.style.display = 'none';

                if (currentPreview) {
                    currentPreview.style.display = 'none';
                }
            }
            
            reader.readAsDataURL(file);
        }

    });
</script>

@endsection