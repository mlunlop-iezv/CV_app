<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'App de CVs')</title>
    <link rel="icon" type="image/x-icon" href="{{ url('assets/favicon.ico') }}">
    
    <link rel="stylesheet" href="{{ url('assets/css/styles.css?r=' . rand(1, 10000)) }}">
</head>

<body>
    
    <header class="main-header">
        <div class="container-css">
            <nav class="main-nav">
                <a class="nav-brand" href="{{ route('main.index') }}">CVS</a>
                <ul class="nav-menu">
                    <li><a href="{{ route('main.index') }}">Inicio</a></li>
                    <li><a href="{{ route('alumnos.index') }}">Lista de CVs</a></li>
                    <li><a href="{{ route('alumnos.create') }}">Crear CV</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container-css">

        @error('general')
            <div class="alert alert-error">
                {{ $message }}
            </div>
        @enderror

        @if(session('general'))
            <div class="alert alert-success">
                {{ session('general') }}
            </div>
        @endif

        @yield('content')

    </main>
    
    @yield('scripts')
    <script src="{{ url('assets/js/main.js?rn=' . rand(1 , 10000)) }}"></script>
</body>

</html>