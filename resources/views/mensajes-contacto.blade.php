@extends('layouts.app')

@section('title', 'Mensajes de contacto')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Mensajes de contacto</h2>
        <p class="text-muted">Consulta los mensajes recibidos mediante el formulario de contacto.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>Nombre</th><th>Correo</th><th>Asunto</th><th>Mensaje</th><th>Estado</th><th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mensajes as $mensaje)
                            <tr>
                                <td>{{ $mensaje->id }}</td>
                                <td class="fw-semibold">{{ $mensaje->name }}</td>
                                <td>{{ $mensaje->email }}</td>
                                <td>{{ $mensaje->subject }}</td>
                                <td style="min-width:220px; white-space:normal">{{ $mensaje->message }}</td>
                                <td>
                                    @if($mensaje->status === 'pendiente')
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @else
                                        <span class="badge bg-success">{{ ucfirst($mensaje->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $mensaje->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">No hay mensajes recibidos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $mensajes->links() }}
        </div>
    </div>
</div>
@endsection
