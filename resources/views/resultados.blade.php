
@extends('layouts.app')

@section('title', 'Resultados de búsqueda')
@section('meta_description', 'Resultados de búsqueda de guías y tutoriales en TechFix Pro.')

@section('content')

<style>
    .results-section {
        padding: 45px 0;
    }

    .results-heading {
        margin-bottom: 25px;
    }

    .results-heading h1 {
        font-size: clamp(25px, 4vw, 35px);
        margin-bottom: 8px;
    }

    .results-heading p {
        color: var(--text-secondary);
    }

    .results-search {
        display: flex;
        gap: 10px;
        margin: 20px 0 30px;
        max-width: 750px;
    }

    .results-search input {
        flex: 1;
        min-width: 0;
    }

    .result-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 21px;
        margin-bottom: 14px;
        transition: .2s ease;
    }

    .result-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    .result-category {
        display: inline-block;
        background: rgba(237,53,71,.12);
        color: var(--primary-light);
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .result-card h2 {
        font-size: 17px;
        margin-bottom: 7px;
    }

    .result-card p {
        color: var(--text-secondary);
        font-size: 13px;
        margin-bottom: 13px;
    }

    .result-link {
        color: var(--primary-light);
        font-weight: 700;
        font-size: 12px;
    }

    .no-results {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 35px 20px;
        text-align: center;
    }

    .no-results h2 {
        margin-bottom: 10px;
    }

    .no-results p {
        color: var(--text-secondary);
        margin-bottom: 20px;
    }

    @media(max-width: 600px) {
        .results-search {
            flex-direction: column;
        }

        .results-search button {
            width: 100%;
        }
    }
</style>

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/inicio">Inicio</a> /
            <a href="/buscar">Buscar</a> /
            Resultados
        </div>

        <h1>Resultados de búsqueda</h1>

        <p>
            Consulta las guías y soluciones relacionadas con tu búsqueda.
        </p>
    </div>
</div>

<section class="results-section">
    <div class="container">

        <form action="/resultados" method="GET" class="results-search">
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Buscar otra guía..."
                aria-label="Buscar otra guía"
                required
            >

            <button type="submit" class="btn btn-primary">
                Buscar
            </button>
        </form>

        <div class="results-heading">
            <h1>
                Resultados para:
                <span class="text-primary">"{{ $q }}"</span>
            </h1>

            <p>
                {{ $resultados->count() }}
                {{ $resultados->count() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}.
            </p>
        </div>

        @forelse($resultados as $resultado)

            <article class="result-card">

                <span class="result-category">
                    {{ $resultado['categoria'] }}
                </span>

                <h2>{{ $resultado['titulo'] }}</h2>

                <p>{{ $resultado['descripcion'] }}</p>

                <a href="{{ $resultado['url'] }}" class="result-link">
                    Consultar guía →
                </a>

            </article>

        @empty

            <div class="no-results">
                <h2>No encontramos coincidencias</h2>

                <p>
                    Intenta utilizar palabras más generales, como
                    Windows, RAM, disco, temperatura o diagnóstico.
                </p>

                <a href="/buscar" class="btn btn-primary">
                    Volver al buscador
                </a>
            </div>

        @endforelse

        <div style="margin-top:25px;">
            <a href="/buscar" class="btn btn-outline">
                Volver a buscar
            </a>
        </div>

    </div>
</section>

@endsection
