@extends('layouts.app')

@section('titulo', 'Catálogo')

@section('contenido')

<section class="pagina-modulo">

    <div class="encabezado-modulo">
        <div>
            <span class="etiqueta-inicio">GESTIÓN EMPRESARIAL</span>
            <h2>Administración del catálogo</h2>
            <p>Consulta y administra los recursos registrados dentro de la plataforma NovaStock.</p>
        </div>
        <div class="icono-modulo">📋</div>
    </div>

    <div class="contenido-modulo">

        <div class="titulo-modulo">
            <div>
                <h3>Bienvenido al módulo de Catálogo</h3>
                <p>Gestiona la información de los artículos y recursos registrados en el sistema.</p>
            </div>
            <span class="estado-modulo">ÁREA OPERATIVA</span>
        </div>

        <h3>Listado de artículos</h3>

        @if($productos->count() > 0)
            <table class="tabla-registros">
                <thead>
                    <tr>
                        <th>Artículo</th>
                        <th>Clasificación</th>
                        <th>Valor</th>
                        <th>Existencias</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->categoria->nombre }}</td>
                        <td>{{ $producto->precio }}</td>
                        <td>{{ $producto->cantidad }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="mensaje-vacio">
                <span>📋</span>
                <h3>Sin registros disponibles</h3>
                <p>No existen artículos registrados en el catálogo.</p>
            </div>
        @endif

    </div>

    <a href="/inicio" class="boton-volver">← Volver al panel principal</a>

</section>

@endsection