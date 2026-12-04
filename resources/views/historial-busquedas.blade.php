@extends('layouts.app')

@section('title', 'Historial de búsquedas')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold">Historial de búsquedas</h2>
            <p class="text-muted mb-0">Consulta las búsquedas realizadas en TechFix Pro.</p>
        </div>
        <span class="badge bg-danger">{{ $historial->total() }} registros</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Usuario</th>
                            <th>Término buscado</th>
                            <th>Resultados</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historial as $busqueda)
                            <tr>
                                <td>{{ $busqueda->id }}</td>
                                <td>{{ $busqueda->user?->name ?? 'Visitante' }}</td>
                                <td class="fw-semibold">{{ $busqueda->search_term }}</td>
                                <td><span class="badge bg-secondary">{{ $busqueda->results_count ?? 0 }}</span></td>
                                <td>{{ $busqueda->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @auth
                                        @if(auth()->id() === $busqueda->user_id || auth()->user()->is_admin)
                                            <form action="{{ route('historial.destroy', $busqueda->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta búsqueda?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Todavía no hay búsquedas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $historial->links() }}
        </div>
    </div>
</div>
@endsection
