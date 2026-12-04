
@extends('layouts.app')

@section('title', 'Reseñas')
@section('meta_description', 'Opiniones de usuarios')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Reseñas
        </div>
        <h1>Reseñas de usuarios</h1>
        <p>Conoce las experiencias y opiniones sobre nuestras guías de soporte técnico.</p>
    </div>
</div>

<main>
    <div class="container">

        <section>
            <header>
                <h2>Opiniones de nuestra comunidad</h2>
                <p>
                    Las experiencias de los usuarios permiten conocer
                    la utilidad de las guías y los recursos informativos
                    disponibles en esta plataforma.
                </p>
                <p>
                    A continuación se muestran algunas opiniones
                    de ejemplo relacionadas con diferentes temas
                    de mantenimiento y diagnóstico de computadoras.
                </p>
            </header>
        </section>

        <section>
            <h2>Reseñas destacadas</h2>

            <div class="card-grid">

                <article class="card">
                    <header>
                        <h3>⭐⭐⭐⭐⭐ Excelente</h3>
                    </header>

                    <p>
                        «Me guiaron paso a paso para cambiar la pasta térmica. Mi laptop bajó 15 °C.»
                    </p>

                    <p class="text-muted" style="font-size:0.85rem;">
                        — Ana M.
                    </p>

                    <footer>
                        <small>Opinión relacionada con mantenimiento de hardware.</small>
                    </footer>
                </article>

                <article class="card">
                    <header>
                        <h3>⭐⭐⭐⭐⭐ Muy claras</h3>
                    </header>

                    <p>
                        «Seguí la guía de instalación de Windows y todo salió a la primera.»
                    </p>

                    <p class="text-muted" style="font-size:0.85rem;">
                        — Carlos R.
                    </p>

                    <footer>
                        <small>Opinión relacionada con instalación de software.</small>
                    </footer>
                </article>

                <article class="card">
                    <header>
                        <h3>⭐⭐⭐⭐ Recomendado</h3>
                    </header>

                    <p>
                        «El diagnóstico me ayudó a identificar que era la RAM y no la placa madre.»
                    </p>

                    <p class="text-muted" style="font-size:0.85rem;">
                        — Laura P.
                    </p>

                    <footer>
                        <small>Opinión relacionada con diagnóstico de hardware.</small>
                    </footer>
                </article>

            </div>
        </section>

        <section>
            <h2>¿Qué puedes encontrar en nuestras guías?</h2>

            <p>
                El sitio reúne información sobre diferentes procedimientos
                de mantenimiento, reparación y diagnóstico de equipos
                de cómputo.
            </p>

            <div class="card-grid">

                <article class="card">
                    <h3>Mantenimiento preventivo</h3>
                    <p>
                        Información sobre limpieza, cuidado de componentes
                        y recomendaciones para conservar el equipo
                        en buenas condiciones.
                    </p>
                </article>

                <article class="card">
                    <h3>Diagnóstico de problemas</h3>
                    <p>
                        Orientación para reconocer síntomas frecuentes
                        y conocer las posibles causas de fallas
                        en una computadora.
                    </p>
                </article>

                <article class="card">
                    <h3>Instalación y configuración</h3>
                    <p>
                        Guías informativas sobre instalación de sistemas
                        operativos, componentes y herramientas de software.
                    </p>
                </article>

            </div>
        </section>

        <section>
            <h2>Importancia de las opiniones</h2>

            <p>
                Las reseñas permiten identificar qué aspectos de una
                guía resultan más comprensibles y cuáles podrían
                mejorarse para facilitar el aprendizaje.
            </p>

            <ul>
                <li>Ayudan a conocer la experiencia de otros usuarios.</li>
                <li>Permiten identificar la claridad de las explicaciones.</li>
                <li>Ofrecen referencias sobre los temas más consultados.</li>
                <li>Contribuyen a mejorar la calidad del contenido informativo.</li>
                <li>Facilitan la identificación de oportunidades de mejora.</li>
            </ul>
        </section>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>
                <strong>Información sobre las reseñas</strong>
                <p>
                    Las opiniones mostradas en esta sección son ejemplos
                    ilustrativos del contenido que puede presentar
                    una página de reseñas. No representan necesariamente
                    testimonios verificados de usuarios reales.
                </p>
            </div>
        </aside>

        <section>
            <h2>Nuestro compromiso con la información</h2>

            <p>
                El objetivo de esta plataforma es ofrecer contenido
                organizado y comprensible sobre mantenimiento,
                diagnóstico y reparación de computadoras.
            </p>

            <p>
                Cada guía busca explicar conceptos técnicos de manera
                accesible, proporcionando información que permita
                comprender mejor el funcionamiento de los componentes
                y los problemas más comunes.
            </p>
        </section>

        <footer>
            <p>
                Gracias por consultar las guías y los recursos
                informativos de nuestra plataforma.
            </p>
        </footer>

    </div>
</main>

@endsection
