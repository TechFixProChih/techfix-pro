
@extends('layouts.app')

@section('title', 'Galería de Reparaciones')
@section('meta_description', 'Antes y después de reparaciones reales')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Galería
        </div>

        <h1>Galería de Reparaciones</h1>
        <p>Algunos ejemplos de trabajos realizados</p>

        <p>
            Conoce algunos de los procedimientos de mantenimiento,
            limpieza y actualización que ayudan a mejorar el rendimiento
            y prolongar la vida útil de los equipos de cómputo.
        </p>
    </div>
</div>

<main>
    <div class="container">

        <section class="gallery-intro">
            <header>
                <h2>Trabajos realizados</h2>
                <p>
                    En esta galería presentamos ejemplos de diferentes
                    intervenciones realizadas en computadoras y sus
                    componentes principales.
                </p>
            </header>

            <article>
                <h3>Comparación de resultados</h3>
                <p>
                    Las fotografías permiten observar las diferencias
                    entre el estado inicial de un componente y el resultado
                    obtenido después de realizar el mantenimiento.
                </p>
            </article>
        </section>

        <section class="repair-gallery">
            <h2>Galería de imágenes</h2>

            <div class="grid-2">

                <figure class="card" style="padding:0;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/6385892/pexels-photo-6385892.jpeg"
                         alt="Antes"
                         style="width:100%;display:block;">

                    <figcaption style="padding:0.8rem 1rem;">
                        <strong>Antes:</strong> Polvo acumulado en el disipador
                        <p>
                            La acumulación de polvo puede dificultar la
                            circulación del aire y afectar la refrigeración
                            interna del equipo.
                        </p>
                    </figcaption>
                </figure>

                <figure class="card" style="padding:0;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/5327981/pexels-photo-5327981.jpeg"
                         alt="Después"
                         style="width:100%;display:block;">

                    <figcaption style="padding:0.8rem 1rem;">
                        <strong>Después:</strong> Disipador limpio
                        <p>
                            Después de retirar cuidadosamente el polvo,
                            el componente queda en mejores condiciones
                            para cumplir su función de refrigeración.
                        </p>
                    </figcaption>
                </figure>

                <figure class="card" style="padding:0;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/35147150/pexels-photo-35147150.jpegs"
                         alt="SSD"
                         style="width:100%;display:block;">

                    <figcaption style="padding:0.8rem 1rem;">
                        Upgrade de HDD a SSD NVMe
                        <p>
                            La actualización del almacenamiento permite
                            mejorar los tiempos de inicio del sistema
                            y la velocidad de acceso a los archivos.
                        </p>
                    </figcaption>
                </figure>

                <figure class="card" style="padding:0;overflow:hidden;">
                    <img src="https://images.pexels.com/photos/10558600/pexels-photo-10558600.jpeg"
                         alt="Pasta"
                         style="width:100%;display:block;">

                    <figcaption style="padding:0.8rem 1rem;">
                        Aplicación de pasta térmica nueva
                        <p>
                            La pasta térmica ayuda a transferir el calor
                            del procesador hacia el disipador, favoreciendo
                            una temperatura de funcionamiento adecuada.
                        </p>
                    </figcaption>
                </figure>

            </div>
        </section>

        <section class="repair-details">
            <header>
                <h2>Tipos de mantenimiento</h2>
                <p>
                    Algunos de los servicios que pueden observarse
                    en los trabajos de esta galería son:
                </p>
            </header>

            <article>
                <h3>Limpieza interna</h3>
                <p>
                    Consiste en retirar el polvo acumulado en ventiladores,
                    disipadores y otras zonas internas de la computadora.
                </p>
            </article>

            <article>
                <h3>Actualización de componentes</h3>
                <p>
                    Incluye la instalación de unidades de almacenamiento
                    y otros componentes compatibles con el equipo.
                </p>
            </article>

            <article>
                <h3>Mantenimiento térmico</h3>
                <p>
                    Comprende la revisión del sistema de refrigeración
                    y la sustitución de pasta térmica cuando es necesario.
                </p>
            </article>
        </section>

        <aside class="gallery-note">
            <h2>Importancia del mantenimiento</h2>
            <p>
                Realizar revisiones periódicas permite detectar problemas,
                conservar los componentes en buenas condiciones y reducir
                el riesgo de fallas relacionadas con el polvo o el calor.
            </p>
        </aside>

        <section class="gallery-conclusion">
            <h2>Resultados del servicio</h2>
            <p>
                Cada reparación requiere una evaluación previa para
                identificar las necesidades específicas del equipo.
                Los procedimientos deben realizarse utilizando herramientas
                adecuadas y siguiendo medidas de seguridad.
            </p>
            <p>
                Nuestro objetivo es ofrecer soluciones que contribuyan
                al funcionamiento correcto y a la conservación de los
                equipos de cómputo.
            </p>
        </section>

    </div>
</main>

@endsection
