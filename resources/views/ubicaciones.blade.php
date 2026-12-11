@extends('layouts.app')

@section('titulo', 'Sedes')

@section('contenido')

<section class="pagina-modulo">

    <div class="encabezado-modulo">
        <div>
            <span class="etiqueta-inicio">GESTIÓN EMPRESARIAL</span>
            <h2>Administración de sedes</h2>
            <p>Consulta y administra las instalaciones y áreas operativas registradas en NovaStock.</p>
        </div>
        <div class="icono-modulo">🏢</div>
    </div>

    <div class="contenido-modulo">

        <div class="titulo-modulo">
            <div>
                <h3>Listado de sedes</h3>
                <p>Consulta los espacios operativos y centros de almacenamiento registrados.</p>
            </div>
            <span class="estado-modulo">ÁREA OPERATIVA</span>
        </div>

        @if($ubicaciones->count() > 0)

            <table class="tabla-registros">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sede</th>
                        <th>Descripción</th>
                        <th>Ubicación</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ubicaciones as $ubicacion)
                    <tr>
                        <td>{{ $ubicacion->id }}</td>
                        <td>{{ $ubicacion->nombre }}</td>
                        <td>{{ $ubicacion->descripcion }}</td>
                        <td>{{ $ubicacion->direccion }}</td>
                        <td>{{ $ubicacion->capacidad }}</td>
                        <td>{{ $ubicacion->estado }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <div class="mensaje-vacio">
                <span>🏢</span>
                <h3>Sin sedes registradas</h3>
                <p>No se han registrado instalaciones o centros operativos.</p>
            </div>

        @endif

    </div>

    <a href="/inicio" class="boton-volver">← Volver al panel principal</a>

</section>

@endsection