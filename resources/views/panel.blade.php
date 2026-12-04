
@extends('layouts.app')

@section('title', 'Panel de Control')
@section('meta_description', 'Panel de administración')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Panel
        </div>
        <h1>Panel de Control</h1>
        <p>Resumen general y administración del contenido de la plataforma</p>
    </div>
</div>

<main>
<div class="container">

    <header>
        <h2>Resumen del sistema</h2>
        <p>Desde este apartado puedes consultar información general sobre los recursos, formularios y contenidos disponibles en el sitio web.</p>
    </header>

    <section>
        <h2>Estadísticas generales</h2>

        <div class="card-grid">

            <div class="card">
                <div class="card-icon blue">📄</div>
                <h3>50</h3>
                <p>Guías y páginas publicadas</p>
                <small>Contenido informativo disponible en la plataforma.</small>
            </div>

            <div class="card">
                <div class="card-icon green">📝</div>
                <h3>5</h3>
                <p>Formularios activos</p>
                <small>Formularios disponibles para los visitantes.</small>
            </div>

            <div class="card">
                <div class="card-icon orange">🔧</div>
                <h3>10+</h3>
                <p>Reparaciones de hardware documentadas</p>
                <small>Procedimientos y soluciones técnicas registradas.</small>
            </div>

        </div>
    </section>

    <section class="content-box">
        <h2>Información del panel</h2>
        <p>El panel de control reúne información importante para conocer el estado general del contenido publicado.</p>

        <article>
            <h3>Gestión de guías</h3>
            <p>Las guías permiten consultar procedimientos de mantenimiento, instalación, diagnóstico y reparación de computadoras.</p>
        </article>

        <article>
            <h3>Control de formularios</h3>
            <p>Los formularios permiten recopilar información de los usuarios y facilitar la comunicación con el sitio web.</p>
        </article>

        <article>
            <h3>Documentación técnica</h3>
            <p>La documentación reúne información sobre problemas frecuentes, componentes de hardware y posibles soluciones.</p>
        </article>
    </section>

    <section class="content-box">
        <h2>Áreas principales del sitio</h2>
        <p>Estas son algunas de las secciones que forman parte de la plataforma.</p>

        <div>
            <article>
                <h3>Diagnóstico de computadoras</h3>
                <p>Información para identificar problemas de funcionamiento y conocer sus posibles causas.</p>
                <a href="/diagnostico">Consultar diagnóstico</a>
            </article>

            <article>
                <h3>Mantenimiento preventivo</h3>
                <p>Recomendaciones para conservar los equipos en buenas condiciones y reducir posibles fallas.</p>
                <a href="/mantenimiento">Consultar mantenimiento</a>
            </article>

            <article>
                <h3>Herramientas informáticas</h3>
                <p>Recursos y programas que pueden ayudar durante las tareas de mantenimiento y reparación.</p>
                <a href="/herramientas">Consultar herramientas</a>
            </article>

            <article>
                <h3>Contacto</h3>
                <p>Espacio destinado a la comunicación y atención de consultas de los visitantes.</p>
                <a href="/contacto">Ir a contacto</a>
            </article>
        </div>
    </section>

    <section class="content-box">
        <h2>Recomendaciones administrativas</h2>

        <ul>
            <li>Revisar periódicamente que los enlaces del sitio funcionen correctamente.</li>
            <li>Mantener actualizada la información de las guías.</li>
            <li>Comprobar que los formularios puedan utilizarse correctamente.</li>
            <li>Organizar el contenido por categorías para facilitar su consulta.</li>
            <li>Verificar que las imágenes tengan descripciones alternativas.</li>
            <li>Conservar copias de seguridad de los archivos importantes.</li>
            <li>Revisar la presentación del sitio en dispositivos móviles.</li>
        </ul>
    </section>

    <aside class="content-box">
        <h2>Importancia del panel de control</h2>
        <p>Un panel de control permite reunir información relevante en un solo lugar. Esto facilita la supervisión del contenido y ayuda a mantener una organización adecuada de los recursos disponibles.</p>
        <p>También permite identificar áreas que necesitan revisión y mantener una visión general del funcionamiento de la plataforma.</p>
    </aside>

    <footer>
        <h2>Administración del sitio</h2>
        <p>La organización, actualización y revisión constante del contenido contribuyen a ofrecer una plataforma clara, funcional y útil para sus visitantes.</p>
        <p class="text-muted">Panel de información general del sistema.</p>
    </footer>

</div>
</main>

@endsection
