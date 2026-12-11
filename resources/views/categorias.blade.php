@extends('layouts.app')

@section('titulo', 'Clasificaciones')

@section('contenido')

<section class="pagina-modulo">

    <div class="encabezado-modulo">
        <div>
            <span class="etiqueta-inicio">GESTIÓN EMPRESARIAL</span>
            <h2>Administración de clasificaciones</h2>
            <p>Organiza y estructura la información de tu catálogo comercial.</p>
        </div>
        <div class="icono-modulo">🗂️</div>
    </div>

    <div class="resumen-modulo">

        <div class="tarjeta-indicador">
            <span>🗃️</span>
            <div>
                <p>Control de registros</p>
                <h3>Clasificación</h3>
            </div>
        </div>

        <div class="tarjeta-indicador">
            <span>📋</span>
            <div>
                <p>Organización</p>
                <h3>Catálogo</h3>
            </div>
        </div>

        <div class="tarjeta-indicador">
            <span>📈</span>
            <div>
                <p>Administración</p>
                <h3>Recursos</h3>
            </div>
        </div>

    </div>

    <div class="contenido-modulo">
        <div class="titulo-modulo">
            <div>
                <h3>Listado de clasificaciones</h3>
                <p>Consulta y administra las categorías de organización del sistema.</p>
            </div>
            <span class="estado-modulo">ÁREA OPERATIVA</span>
        </div>

        @if($categorias->count() > 0)
            <ul class="lista-registros">
                @foreach($categorias as $categoria)
                    <li>
                        {{ $categoria->nombre }} -
                        {{ $categoria->descripcion }}
                    </li>
                @endforeach
            </ul>
        @else
            <div class="mensaje-vacio">
                <span>🗂️</span>
                <h3>Sin clasificaciones registradas</h3>
                <p>Aún no existen registros disponibles para esta sección.</p>
            </div>
        @endif
    </div>

    <a href="/inicio" class="boton-volver">← Volver al panel principal</a>

</section>

@endsection