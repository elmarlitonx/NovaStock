@extends('layouts.app')

@section('titulo', 'Panel Principal')

@section('contenido')

<section class="inicio-zaiko">

    <div class="bienvenida-zaiko">
        <span class="etiqueta-inicio">PLATAFORMA DE GESTIÓN COMERCIAL</span>
        <h2>¡Bienvenido a NovaStock!</h2>
        <p>Gestiona recursos, productos y operaciones desde una sola plataforma.</p>
    </div>

    <div class="titulo-modulos">
        <h2>Áreas de gestión</h2>
        <p>Selecciona el módulo que deseas administrar.</p>
    </div>

    <div class="tarjetas-zaiko">

        <a href="/categorias" class="tarjeta-zaiko">
            <span class="icono-zaiko">🗂️</span>
            <h3>Clasificaciones</h3>
            <p>Organiza los registros según su tipo y categoría.</p>
            <span class="enlace-zaiko">Acceder →</span>
        </a>

        <a href="/productos" class="tarjeta-zaiko">
            <span class="icono-zaiko">📋</span>
            <h3>Catálogo</h3>
            <p>Administra toda la información de los artículos registrados.</p>
            <span class="enlace-zaiko">Acceder →</span>
        </a>

        <a href="/ventas" class="tarjeta-zaiko">
            <span class="icono-zaiko">💳</span>
            <h3>Transacciones</h3>
            <p>Consulta y supervisa las operaciones realizadas.</p>
            <span class="enlace-zaiko">Acceder →</span>
        </a>

        <a href="/ubicaciones" class="tarjeta-zaiko">
            <span class="icono-zaiko">🏢</span>
            <h3>Sedes</h3>
            <p>Gestiona los espacios y áreas donde se distribuyen los recursos.</p>
            <span class="enlace-zaiko">Acceder →</span>
        </a>

        <a href="/usuarios" class="tarjeta-zaiko">
            <span class="icono-zaiko">👨‍💼</span>
            <h3>Personal</h3>
            <p>Administra los perfiles y permisos de los usuarios.</p>
            <span class="enlace-zaiko">Acceder →</span>
        </a>

    </div>

    <div class="pie-inicio">
        <p>NovaStock | Plataforma de gestión y control empresarial</p>
    </div>

</section>

@endsection