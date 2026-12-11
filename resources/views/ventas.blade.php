@extends('layouts.app')

@section('titulo', 'Transacciones')

@section('contenido')

<section class="pagina-modulo">

    <div class="encabezado-modulo">
        <div>
            <span class="etiqueta-inicio">GESTIÓN EMPRESARIAL</span>
            <h2>Administración de transacciones</h2>
            <p>Consulta las operaciones comerciales registradas en la plataforma NovaStock.</p>
        </div>
        <div class="icono-modulo">💳</div>
    </div>

    <div class="contenido-modulo">

        <div class="titulo-modulo">
            <div>
                <h3>Historial de transacciones</h3>
                <p>Visualiza el detalle de las operaciones registradas en el sistema.</p>
            </div>
            <span class="estado-modulo">ÁREA OPERATIVA</span>
        </div>

        @if($ventas->count() > 0)

            <table class="tabla-registros">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Artículo</th>
                        <th>Fecha</th>
                        <th>Unidades</th>
                        <th>Valor unitario</th>
                        <th>Importe total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ventas as $venta)
                    <tr>
                        <td>{{ $venta->id }}</td>
                        <td>{{ $venta->producto->nombre }}</td>
                        <td>{{ $venta->fecha }}</td>
                        <td>{{ $venta->cantidad }}</td>
                        <td>{{ $venta->precio_unitario }}</td>
                        <td>{{ $venta->total }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <div class="mensaje-vacio">
                <span>💳</span>
                <h3>Sin transacciones registradas</h3>
                <p>No se han registrado operaciones comerciales hasta el momento.</p>
            </div>

        @endif

    </div>

    <a href="/inicio" class="boton-volver">← Volver al panel principal</a>

</section>

@endsection