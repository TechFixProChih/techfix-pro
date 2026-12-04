
@extends('layouts.app')

@section('title', 'Buscar guías')
@section('meta_description', 'Encuentra tutoriales, soluciones y guías de reparación para tu computadora en TechFix Pro.')

@section('content')

<style>
    .search-hero {
        padding: 65px 20px 55px;
        text-align: center;
        background:
            radial-gradient(circle at 50% 0%, rgba(237,53,71,.18), transparent 55%),
            var(--background-secondary);
        border-bottom: 1px solid var(--border);
    }

    .search-label {
        display: inline-block;
        color: var(--primary-light);
        background: rgba(237,53,71,.10);
        border: 1px solid rgba(237,53,71,.25);
        border-radius: 30px;
        padding: 6px 14px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 17px;
    }

    .search-hero h1 {
        font-size: clamp(30px, 5vw, 46px);
        line-height: 1.2;
        margin-bottom: 13px;
    }

    .search-hero p {
        color: var(--text-secondary);
        max-width: 650px;
        margin: 0 auto 28px;
    }

    .search-form {
        display: flex;
        gap: 10px;
        max-width: 720px;
        margin: auto;
        padding: 9px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 13px;
        box-shadow: var(--shadow);
    }

    .search-form input {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        color: var(--text);
        padding: 12px;
        font-size: 14px;
    }

    .search-form input:focus {
        box-shadow: none;
    }

    .search-form button {
        flex-shrink: 0;
    }

    .popular-searches {
        margin-top: 19px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        color: var(--text-secondary);
        font-size: 12px;
    }

    .popular-searches a {
        color: var(--primary-light);
        border: 1px solid var(--border);
        padding: 5px 10px;
        border-radius: 20px;
    }

    .popular-searches a:hover {
        background: rgba(237,53,71,.12);
        border-color: var(--primary);
    }

    .search-content {
        padding: 45px 0;
    }

    .search-category {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .search-category .category-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        background: rgba(237,53,71,.12);
        border-radius: 11px;
        color: var(--primary-light);
        font-size: 21px;
    }

    .search-category h3 {
        font-size: 16px;
        margin: 0;
    }

    .search-category p {
        font-size: 13px;
        color: var(--text-secondary);
        flex: 1;
    }

    .search-category a {
        color: var(--primary-light);
        font-size: 12px;
        font-weight: 700;
    }

    .search-tips {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
        gap: 15px;
    }

    .search-tip {
        padding: 18px;
        background: var(--surface-light);
        border: 1px solid var(--border);
        border-radius: 10px;
    }

    .search-tip strong {
        display: block;
        margin-bottom: 5px;
        color: var(--text);
    }

    .search-tip p {
        color: var(--text-secondary);
        font-size: 12px;
    }

    @media(max-width: 600px) {
        .search-hero {
            padding: 45px 15px;
        }

        .search-form {
            flex-direction: column;
            padding: 12px;
        }

        .search-form button {
            width: 100%;
        }

        .search-content {
            padding: 30px 0;
        }
    }
</style>

<div class="search-hero">
    <div class="container">

        <span class="search-label">CENTRO DE CONOCIMIENTO</span>

        <h1>¿Qué problema necesitas resolver?</h1>

        <p>
            Busca tutoriales, procedimientos de mantenimiento,
            soluciones de hardware y guías de diagnóstico para tu computadora.
        </p>

        <form action="{{ route('resultados') }}" method="GET" class="search-form">
    <input
        type="search"
        name="q"
        placeholder="Ejemplo: computadora lenta, RAM, Windows..."
        value="{{ request('q') }}"
        aria-label="Escribe lo que deseas buscar"
        required
    >

    <button type="submit" class="btn btn-primary">
        Buscar guías
    </button>
</form>


        <div class="popular-searches">
            <span>Búsquedas populares:</span>
            <a href="/resultados?q=Windows">Windows</a>
            <a href="/resultados?q=RAM">RAM</a>
            <a href="/resultados?q=pasta térmica">Pasta térmica</a>
            <a href="/resultados?q=pantalla azul">Pantalla azul</a>
        </div>

    </div>
</div>

<section class="search-content">
    <div class="container">

        <div class="section-title">Explora por categoría</div>

        <p class="section-description">
            También puedes encontrar información navegando directamente
            por las áreas de soporte técnico.
        </p>

        <div class="card-grid">

            <article class="card search-category">
                <div class="category-icon">⚙</div>
                <h3>Mantenimiento</h3>
                <p>
                    Limpieza de componentes, actualizaciones,
                    optimización y mantenimiento preventivo.
                </p>
                <a href="/mantenimiento">Explorar mantenimiento →</a>
            </article>

            <article class="card search-category">
                <div class="category-icon">▣</div>
                <h3>Reparación de hardware</h3>
                <p>
                    Procedimientos relacionados con memoria RAM,
                    discos, baterías y otros componentes.
                </p>
                <a href="/cambiar-ram">Explorar hardware →</a>
            </article>

            <article class="card search-category">
                <div class="category-icon">⌘</div>
                <h3>Diagnóstico</h3>
                <p>
                    Identifica posibles causas de fallos,
                    lentitud, sobrecalentamiento y errores.
                </p>
                <a href="/diagnostico">Explorar diagnósticos →</a>
            </article>

            <article class="card search-category">
                <div class="category-icon">▤</div>
                <h3>Instalación de Windows</h3>
                <p>
                    Consulta las etapas de instalación
                    y configuración del sistema operativo.
                </p>
                <a href="/instalar-windows">Ver guía de Windows →</a>
            </article>

            <article class="card search-category">
                <div class="category-icon">🔧</div>
                <h3>Herramientas</h3>
                <p>
                    Conoce herramientas físicas y programas
                    útiles para el mantenimiento de equipos.
                </p>
                <a href="/herramientas">Ver herramientas →</a>
            </article>

            <article class="card search-category">
                <div class="category-icon">▧</div>
                <h3>Blog y tutoriales</h3>
                <p>
                    Consulta artículos, recomendaciones
                    y contenido informativo de tecnología.
                </p>
                <a href="/blog">Explorar artículos →</a>
            </article>

        </div>

        <div class="content-box" style="margin-top:30px;">

            <h2>Accesos rápidos</h2>

            <p class="section-description">
                Algunas de las guías más útiles para resolver problemas frecuentes.
            </p>

            <div class="card-grid">

                <article class="card">
                    <h3>Instalar pasta térmica</h3>
                    <p>Conoce las herramientas y los pasos generales del procedimiento.</p>
                    <a href="/pasta-termica">Consultar guía →</a>
                </article>

                <article class="card">
                    <h3>Cambiar memoria RAM</h3>
                    <p>Aprende sobre la memoria del equipo y su sustitución.</p>
                    <a href="/cambiar-ram">Consultar guía →</a>
                </article>

                <article class="card">
                    <h3>Solucionar pantalla azul</h3>
                    <p>Identifica errores comunes del sistema operativo.</p>
                    <a href="/pantalla-azul">Consultar guía →</a>
                </article>

                <article class="card">
                    <h3>Problemas de sobrecalentamiento</h3>
                    <p>Conoce posibles causas y recomendaciones de diagnóstico.</p>
                    <a href="/sobrecalentamiento">Consultar guía →</a>
                </article>

            </div>
        </div>

        <div class="content-box">
            <h2>Consejos para encontrar mejores resultados</h2>

            <div class="search-tips">

                <div class="search-tip">
                    <strong>1. Usa palabras clave</strong>
                    <p>Prueba términos como RAM, Windows, teclado o batería.</p>
                </div>

                <div class="search-tip">
                    <strong>2. Describe el problema</strong>
                    <p>También puedes buscar síntomas como PC lenta o sobrecalentamiento.</p>
                </div>

                <div class="search-tip">
                    <strong>3. Prueba términos relacionados</strong>
                    <p>Si no encuentras una guía, intenta con otro término más general.</p>
                </div>

            </div>

            <blockquote>
                <p>
                    Una buena búsqueda es el primer paso para encontrar
                    una solución adecuada.
                </p>
                <footer>— Equipo TechFix Pro</footer>
            </blockquote>
        </div>

        <div class="text-center">
            <a href="/inicio" class="btn btn-outline">
                Volver al inicio
            </a>
        </div>

    </div>
</section>

@endsection
