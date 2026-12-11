<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('titulo') | NovaStock</title>
</head>
<body>

    <header>
        <h1>NovaStock | Plataforma de Gestión Empresarial</h1>

        <nav>
            <a href="/inicio">Inicio</a>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>NovaStock © {{ date('Y') }} | Sistema de administración y control empresarial</p>
    </footer>

</body>
</html>