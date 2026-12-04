@extends('layouts.app')

@section('title', 'Registros e inicios de sesión')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Registros e inicios de sesión</h2>
        <p class="text-muted">Consulta los usuarios registrados y sus accesos al sistema.</p>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3"><h5 class="fw-bold mb-0">Usuarios registrados</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>ID</th><th>Nombre</th><th>Correo electrónico</th><th>Fecha de registro</th></tr></thead>
                    <tbody>
                        @forelse($usuarios as $usuario)
                            <tr><td>{{ $usuario->id }}</td><td class="fw-semibold">{{ $usuario->name }}</td><td>{{ $usuario->email }}</td><td>{{ $usuario->created_at?->format('d/m/Y H:i') }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">No hay usuarios registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $usuarios->links() }}
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3"><h5 class="fw-bold mb-0">Historial de inicios de sesión</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light"><tr><th>Usuario</th><th>Correo electrónico</th><th>Fecha de acceso</th></tr></thead>
                    <tbody>
                        @forelse($iniciosSesion as $acceso)
                            <tr><td class="fw-semibold">{{ $acceso->user_name }}</td><td>{{ $acceso->email }}</td><td>{{ $acceso->created_at?->format('d/m/Y H:i') }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">No hay inicios de sesión registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $iniciosSesion->links() }}
        </div>
    </div>
</div>
@endsection
