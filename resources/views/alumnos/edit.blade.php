@extends('template.base')

@section('title', 'Editar Perfil')

@section('content')
    <h2>Editar Perfil: {{ $alumno->nombre }} {{ $alumno->apellidos }}</h2>
    <hr>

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

    <form class="cv-form" action="{{ route('alumnos.update', $alumno->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <fieldset>
            <legend>Datos Personales</legend>

            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input class="form-input" id="nombre" type="text" name="nombre" value="{{ old('nombre', $alumno->nombre) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="apellidos">Apellidos:</label>
                <input class="form-input" id="apellidos" type="text" name="apellidos"
                    value="{{ old('apellidos', $alumno->apellidos) }}" required>
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input class="form-input" id="correo" type="email" name="correo"
                    value="{{ old('correo', $alumno->correo) }}" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input class="form-input" id="telefono" type="tel" name="telefono"
                    value="{{ old('telefono', $alumno->telefono) }}">
            </div>

            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input class="form-input" id="fecha_nacimiento" type="date" name="fecha_nacimiento"
                    value="{{ old('fecha_nacimiento', $alumno->fecha_nacimiento) }}">
            </div>

            <div class="form-group">
                <label>Foto Actual:</label>

                <div class="current-photo-preview" id="current-photo-preview">
                    @if($alumno->fotografia)
                        <img src="{{ route('alumnos.foto', $alumno) }}" alt="Foto actual">
                    @else
                        <p>(No hay foto subida)</p>
                    @endif
                </div>

                <div class="delete-photo-checkbox">
                    <label>
                        <input type="checkbox" name="delete_fotografia" value="delete">
                        Marcar para eliminar la foto actual
                    </label>
                </div>

                <label for="fotografia" style="margin-top: 1rem;">Subir nueva fotografía (opcional):</label>

                <div id="drop-zone" class="drop-zone-css">
                    <span class="drop-zone-text">Arrastra y suelta una imagen aquí, o haz clic para seleccionar</span>
                    <input class="form-input" id="fotografia" type="file" name="fotografia" accept="image/*"
                        style="display: none;">

                    <div id="image-preview" class="drop-zone-preview"></div>
                </div>
                <small>Si subes una nueva, la foto actual se reemplazará.</small>
            </div>
        </fieldset>

        <fieldset>
            <legend>Perfil Académico y Profesional</legend>

            <div class="form-group">
                <label for="nota_media">Nota Media (0.00 - 10.00):</label>
                <input class="form-input" id="nota_media" type="number" name="nota_media" step="0.01" min="0" max="10"
                    value="{{ old('nota_media', $alumno->nota_media) }}">
            </div>

            <div class="form-group">
                <label for="experiencia">Experiencia:</label>
                <textarea class="form-textarea" id="experiencia" name="experiencia"
                    rows="5">{{ old('experiencia', $alumno->experiencia) }}</textarea>
            </div>

            <div class="form-group">
                <label for="formacion">Formación:</label>
                <textarea class="form-textarea" id="formacion" name="formacion"
                    rows="5">{{ old('formacion', $alumno->formacion) }}</textarea>
            </div>

            <div class="form-group">
                <label for="habilidades">Habilidades:</label>
                <textarea class="form-textarea" id="habilidades" name="habilidades"
                    rows="5">{{ old('habilidades', $alumno->habilidades) }}</textarea>
            </div>
        </fieldset>

        <div class="form-group">
            <button class="btn-css btn-primary-css" type="submit">Actualizar Cambios</button>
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