@extends('layouts.app')

@section('titulo', 'Personal')

@section('contenido')

<section class="pagina-modulo">

    <div class="encabezado-modulo">
        <div>
            <span class="etiqueta-inicio">GESTIÓN EMPRESARIAL</span>
            <h2>Administración del personal</h2>
            <p>Consulta y supervisa los perfiles registrados en la plataforma NovaStock.</p>
        </div>
        <div class="icono-modulo">👨‍💼</div>
    </div>

    <div class="contenido-modulo">

        <div class="titulo-modulo">
            <div>
                <h3>Directorio de personal</h3>
                <p>Visualiza la información de los colaboradores registrados en el sistema.</p>
            </div>
            <span class="estado-modulo">ÁREA OPERATIVA</span>
        </div>

        @if($usuarios->count() > 0)

            <table class="tabla-registros">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Colaborador</th>
                        <th>Correo corporativo</th>
                        <th>Fecha de incorporación</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ $usuario->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        @else

            <div class="mensaje-vacio">
                <span>👨‍💼</span>
                <h3>Sin personal registrado</h3>
                <p>No se han registrado colaboradores en la plataforma.</p>
            </div>

        @endif

    </div>

    <a href="/inicio" class="boton-volver">← Volver al panel principal</a>

</section>

@endsection