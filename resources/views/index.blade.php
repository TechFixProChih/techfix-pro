@extends('layouts.app')

@section('title', 'Inicio')
@section('meta_description', 'Guías profesionales de reparación de PCs')

@section('content')

<section class="hero">
    <div class="container hero-inner">
        <span class="hero-badge">Proyecto Final MVC · 50+ guías</span>

        <h1>Repara, mantén e instala Windows como un profesional</h1>

        <p>
            Tutoriales paso a paso para instalación de Windows,
            cambio de pasta térmica, upgrades de hardware y diagnóstico de fallas.
        </p>

        <div class="hero-actions">
            <a href="/instalar-windows" class="btn btn-primary">
                Instalar Windows →
            </a>

            <a href="/pasta-termica" class="btn btn-outline">
                Cambiar pasta térmica
            </a>
        </div>

        <div class="hero-information">
            <p>
                Aprende los procedimientos fundamentales para mantener,
                actualizar y reparar diferentes equipos de cómputo.
            </p>
        </div>
    </div>
</section>

<div class="container home-container">

        <section class="section">
            <header>
                <h2 class="section-title">Categorías principales</h2>
                <p class="section-subtitle">
                    Selecciona el tipo de guía que requieres
                </p>
            </header>

            <p>
                Explora nuestras diferentes categorías y encuentra
                información sobre mantenimiento, instalación de sistemas
                operativos, componentes y solución de problemas.
            </p>

            <div class="card-grid">

                <article class="card">
                    <div class="card-icon blue">💻</div>
                    <h3>Instalar Windows</h3>
                    <p>
                        Guía completa desde crear el USB hasta drivers
                        y actualizaciones.
                    </p>
                    <a href="/instalar-windows">Ver guía completa →</a>
                </article>

                <article class="card">
                    <div class="card-icon orange">🌡️</div>
                    <h3>Pasta térmica</h3>
                    <p>
                        Cómo cambiarla correctamente y bajar las
                        temperaturas de tu CPU.
                    </p>
                    <a href="/pasta-termica">Ver procedimiento →</a>
                </article>

                <article class="card">
                    <div class="card-icon green">🧹</div>
                    <h3>Mantenimiento</h3>
                    <p>
                        Limpieza, actualizaciones y optimización
                        para alargar la vida del equipo.
                    </p>
                    <a href="/mantenimiento">Ver checklist →</a>
                </article>

                <article class="card">
                    <div class="card-icon purple">🔍</div>
                    <h3>Diagnóstico</h3>
                    <p>
                        Identifica pantallas azules, sobrecalentamiento,
                        lentitud y más.
                    </p>
                    <a href="/diagnostico">Diagnosticar →</a>
                </article>

                <article class="card">
                    <div class="card-icon red">🛠️</div>
                    <h3>Hardware</h3>
                    <p>
                        Cambiar RAM, SSD, batería, pantalla
                        y más componentes.
                    </p>
                    <a href="/cambiar-ram">Ver upgrades →</a>
                </article>

                <article class="card">
                    <div class="card-icon blue">🧰</div>
                    <h3>Herramientas</h3>
                    <p>
                        Lista de herramientas físicas y software recomendado.
                    </p>
                    <a href="/herramientas">Ver lista →</a>
                </article>

            </div>
        </section>

        <section class="section">
            <header>
                <h2 class="section-title">Estadísticas del proyecto</h2>
                <p class="section-subtitle">
                    Organización de las guías disponibles por área técnica.
                </p>
            </header>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Área</th>
                            <th>Guías</th>
                            <th>Nivel</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Instalación de Windows</td>
                            <td>5</td>
                            <td>
                                <span class="badge badge-blue">Intermedio</span>
                            </td>
                            <td>
                                <progress value="100" max="100">100%</progress>
                            </td>
                        </tr>

                        <tr>
                            <td>Mantenimiento preventivo</td>
                            <td>4</td>
                            <td>
                                <span class="badge badge-green">Básico</span>
                            </td>
                            <td>
                                <progress value="100" max="100">100%</progress>
                            </td>
                        </tr>

                        <tr>
                            <td>Pasta térmica</td>
                            <td>3</td>
                            <td>
                                <span class="badge badge-orange">Avanzado</span>
                            </td>
                            <td>
                                <progress value="100" max="100">100%</progress>
                            </td>
                        </tr>

                        <tr>
                            <td>Reparaciones de hardware</td>
                            <td>10</td>
                            <td>
                                <span class="badge badge-orange">Avanzado</span>
                            </td>
                            <td>
                                <progress value="100" max="100">100%</progress>
                            </td>
                        </tr>

                        <tr>
                            <td>Diagnóstico de fallas</td>
                            <td>5</td>
                            <td>
                                <span class="badge badge-blue">Intermedio</span>
                            </td>
                            <td>
                                <progress value="100" max="100">100%</progress>
                            </td>
                        </tr>
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3">Estado general de las categorías</th>
                            <td>Completadas</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <aside>
                <h3>Sobre las estadísticas</h3>
                <p>
                    Esta tabla presenta una distribución de las guías
                    por especialidad y el estado de desarrollo de cada área.
                </p>
            </aside>
        </section>

        <section class="section">
            <header>
                <h2 class="section-title">Consejos de mantenimiento</h2>
                <p class="section-subtitle">
                    Recomendaciones para conservar tu computadora.
                </p>
            </header>

            <div class="alert alert-info">
                <span class="alert-icon">💡</span>

                <div>
                    <strong>Consejo del día:</strong>
                    El mantenimiento preventivo cada 6 meses
                    (limpieza + revisión de temperaturas + cambio de pasta
                    térmica cuando sea necesario) puede ayudar a conservar
                    tu equipo de cómputo durante más tiempo.
                </div>
            </div>

            <article>
                <h3>Realiza revisiones periódicas</h3>
                <p>
                    Comprobar el estado de los componentes permite
                    identificar posibles problemas antes de que
                    afecten el funcionamiento del equipo.
                </p>
            </article>

            <article>
                <h3>Mantén actualizado el sistema</h3>
                <p>
                    Las actualizaciones del sistema operativo y de los
                    controladores ayudan a mejorar la compatibilidad,
                    estabilidad y seguridad.
                </p>
            </article>

            <article>
                <h3>Cuida la ventilación</h3>
                <p>
                    Evita bloquear las entradas y salidas de aire
                    de la computadora para favorecer una correcta
                    circulación y refrigeración.
                </p>
            </article>
        </section>

        <section class="section">
            <h2 class="section-title">¿Qué encontrarás en este sitio?</h2>

            <p>
                Este proyecto reúne información técnica organizada
                para facilitar el aprendizaje sobre reparación
                y mantenimiento de computadoras.
            </p>

            <ul>
                <li>Procedimientos explicados paso a paso.</li>
                <li>Información sobre componentes de hardware.</li>
                <li>Recomendaciones de programas de diagnóstico.</li>
                <li>Soluciones para problemas frecuentes.</li>
                <li>Consejos para el mantenimiento preventivo.</li>
            </ul>

            <footer>
                <p>
                    Explora las categorías disponibles y consulta
                    las guías para ampliar tus conocimientos
                    sobre el mantenimiento de equipos de cómputo.
                </p>
            </footer>
        </section>

</div>

@endsection
