
@extends('layouts.app')

@section('title', 'Tutoriales en Video')
@section('meta_description', 'Videos paso a paso de reparación')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Videos
        </div>
        <header>
            <h1>Tutoriales en Video</h1>
            <p>Aprende mediante recursos audiovisuales sobre mantenimiento y reparación de computadoras.</p>
        </header>
    </div>
</div>

<main>
    <div class="container">

        <section class="content-box">
            <header>
                <h2>Aprende con nuestros tutoriales</h2>
            </header>

            <p>
                Los tutoriales audiovisuales son una herramienta de aprendizaje
                que permite comprender mejor diferentes procedimientos
                relacionados con el mantenimiento y funcionamiento
                de las computadoras.
            </p>

            <p>
                A través de explicaciones visuales y auditivas es posible
                conocer los componentes de un equipo, identificar herramientas
                y comprender las etapas generales de determinados procesos
                técnicos.
            </p>

            <p>
                En esta sección se presentan recursos relacionados con
                la instalación de sistemas operativos y el mantenimiento
                de componentes internos.
            </p>
        </section>

        <section class="content-box">
            <header>
                <h2>Biblioteca de tutoriales</h2>
                <p>
                    Selecciona el contenido que deseas consultar.
                </p>
            </header>

            <div class="grid-2">

                <article class="card">
                    <header>
                        <h3>Instalación de Windows 11</h3>
                    </header>

                    <style>
    .video-container {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        border-radius: 8px;
        margin: 0.8rem 0;
    }

    .video-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

<figure>
    <div class="video-container">
        <iframe
            src="https://www.youtube.com/embed/eeJZAu5yzSU"
            title="Instalación de Windows 11"
            allowfullscreen>
        </iframe>
    </div>

    <figcaption class="text-muted">
        Tutorial sobre el proceso general de instalación
        del sistema operativo Windows 11.
    </figcaption>
</figure>

                    <p class="text-muted" style="font-size:0.9rem;">
                        Duración aproximada: 19 minutos
                    </p>

                    <h4>Temas relacionados</h4>

                    <ul>
                        <li>Preparación del equipo.</li>
                        <li>Creación de un medio de instalación.</li>
                        <li>Configuración inicial de Windows.</li>
                        <li>Instalación de controladores.</li>
                    </ul>

                    <p>
                        Este contenido permite conocer las etapas principales
                        de instalación y configuración de un sistema operativo.
                    </p>
                </article>

                <article class="card">
                    <header>
                        <h3>Cambio de pasta térmica</h3>
                    </header>

                     <style>
    .video-container {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        overflow: hidden;
        border-radius: 8px;
        margin: 0.8rem 0;
    }

    .video-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

<figure>
    <div class="video-container">
        <iframe
            src="https://www.youtube.com/embed/GI0ijn7sSEA"
            title="Instalación de Windows 11"
            allowfullscreen>
        </iframe>
    </div>

    <figcaption class="text-muted">
        Tutorial de como cambiar la pasta termica y limpiar la tarjeta de video
    </figcaption>
</figure>


                    <p class="text-muted" style="font-size:0.9rem;">
                        Duración aproximada: 17 minutos
                    </p>

                    <h4>Temas relacionados</h4>

                    <ul>
                        <li>Función de la pasta térmica.</li>
                        <li>Importancia de la transferencia de calor.</li>
                        <li>Materiales utilizados en el mantenimiento.</li>
                        <li>Cuidados del sistema de refrigeración.</li>
                    </ul>

                    <p>
                        Este tutorial permite comprender la importancia
                        del mantenimiento térmico y el funcionamiento
                        del sistema de refrigeración.
                    </p>
                </article>

            </div>
        </section>

       

        <section class="content-box">
            <header>
                <h2>Ventajas del aprendizaje audiovisual</h2>
            </header>

            <p>
                Los recursos audiovisuales complementan la información
                escrita y facilitan la comprensión de conceptos técnicos.
            </p>

            <article>
                <h3>Explicaciones visuales</h3>
                <p>
                    Permiten observar componentes, herramientas y diferentes
                    elementos relacionados con los procedimientos técnicos.
                </p>
            </article>

            <article>
                <h3>Mejor comprensión</h3>
                <p>
                    La combinación de imágenes, sonido y explicaciones
                    facilita la comprensión de determinados conceptos.
                </p>
            </article>

            <article>
                <h3>Aprendizaje autónomo</h3>
                <p>
                    Cada visitante puede consultar los recursos disponibles
                    y avanzar a su propio ritmo.
                </p>
            </article>

            <article>
                <h3>Complemento educativo</h3>
                <p>
                    Los videos y audios pueden utilizarse junto con guías
                    escritas para ampliar los conocimientos sobre informática.
                </p>
            </article>
        </section>

        <section class="content-box">
            <h2>Recomendaciones para aprovechar los tutoriales</h2>

            <p>
                Para obtener mejores resultados durante el aprendizaje,
                es recomendable seguir algunas prácticas.
            </p>

            <ol>
                <li>Selecciona el tutorial relacionado con el tema que necesitas aprender.</li>
                <li>Observa el contenido completo antes de realizar cualquier procedimiento.</li>
                <li>Identifica las herramientas y componentes mencionados.</li>
                <li>Consulta información adicional cuando tengas dudas.</li>
                <li>Comprueba que las instrucciones correspondan a tu modelo de equipo.</li>
                <li>Toma notas de los conceptos más importantes.</li>
            </ol>

            <aside>
                <h3>Consejo de aprendizaje</h3>
                <p>
                    No es necesario realizar inmediatamente todos los
                    procedimientos que aparecen en un tutorial. Primero
                    comprende cada etapa y asegúrate de conocer los riesgos
                    relacionados con la actividad.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <h2>Seguridad durante los procedimientos</h2>

            <p>
                Los tutoriales tienen fines educativos y no sustituyen
                la capacitación necesaria para realizar reparaciones
                especializadas.
            </p>

            <ul>
                <li>Apaga y desconecta el equipo antes de realizar mantenimiento físico.</li>
                <li>Utiliza herramientas adecuadas para cada procedimiento.</li>
                <li>Evita manipular componentes eléctricos sin capacitación.</li>
                <li>Realiza copias de seguridad antes de modificar el sistema operativo.</li>
                <li>Consulta las recomendaciones del fabricante.</li>
                <li>Solicita ayuda profesional cuando el procedimiento supere tus conocimientos.</li>
            </ul>

            <aside>
                <h3>Importante</h3>
                <p>
                    No abras fuentes de poder ni manipules circuitos eléctricos
                    internos. Algunos componentes pueden representar riesgos
                    incluso cuando el equipo está desconectado.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <header>
                <h2>Conclusión</h2>
            </header>

            <p>
                Los tutoriales en video y los recursos de audio representan
                una forma complementaria de aprender sobre mantenimiento,
                diagnóstico y reparación de computadoras.
            </p>

            <p>
                Consultar estos materiales permite ampliar los conocimientos
                técnicos, reconocer herramientas y comprender mejor
                el funcionamiento de los componentes.
            </p>

            <footer>
                <p class="text-muted">
                    Continúa aprendiendo y utiliza siempre las recomendaciones
                    de seguridad antes de realizar cualquier procedimiento.
                </p>
            </footer>
        </section>

    </div>
</main>

@endsection
