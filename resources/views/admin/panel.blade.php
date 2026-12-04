@extends('layouts.app')

@section('title', 'Panel de administración')

@section('content')

<div class="container" style="padding:40px 20px;">

    <h1>Panel de administración</h1>
    <p>Bienvenido, {{ Auth::user()->name }}.</p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; margin-top:30px;">

        <a href="{{ route('admin.actividad') }}"
           style="padding:30px; background:#ED3547; color:white; border-radius:12px; text-decoration:none;">
            <h2>Registros e inicios de sesión</h2>
            <p>Consulta las cuentas registradas y la actividad de acceso.</p>
        </a>

        <a href="{{ route('admin.mensajes') }}"
           style="padding:30px; background:#252525; color:white; border-radius:12px; text-decoration:none;">
            <h2>Mensajes de contacto</h2>
            <p>Consulta los mensajes enviados desde el formulario de contacto.</p>
        </a>

    </div>

</div>

@endsection
