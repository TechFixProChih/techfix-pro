
@extends('layouts.app')

@section('title', 'Solicitar Servicio')
@section('meta_description', 'Formulario de solicitud de servicio técnico')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Solicitud de servicio
        </div>
        <header>
            <h1>Solicitar Servicio Técnico</h1>
            <p>Completa el formulario y nos pondremos en contacto contigo</p>
        </header>
    </div>
</div>

<main>
    <div class="container" style="max-width:640px;">

        <section class="content-box">
            <header>
                <h2>Solicitud de asistencia técnica</h2>
            </header>

            <p>
                A través de este formulario puedes proporcionar información
                sobre el problema que presenta tu computadora y el tipo
                de servicio que necesitas.
            </p>

            <p>
                Los datos proporcionados permiten conocer mejor tu situación
                y contar con información inicial para evaluar el servicio
                solicitado.
            </p>

            <aside>
                <h3>Antes de comenzar</h3>
                <p>
                    Procura describir los síntomas de tu equipo con claridad.
                    Si conoces el modelo de tu computadora o cuándo comenzó
                    a presentar problemas, puedes incluir esa información
                    en la descripción.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <header>
                <h2>Formulario de solicitud</h2>
                <p>
                    Completa los siguientes apartados con información
                    clara y precisa.
                </p>
            </header>

            <form method="POST" action="/solicitud-servicio">
                @csrf

                <fieldset>
                    <legend>Datos del cliente</legend>

                    <p>
                        Proporciona tus datos de contacto para facilitar
                        la comunicación relacionada con la solicitud.
                    </p>

                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono">
                    </div>

                    <small>
                        Verifica que los datos de contacto estén escritos
                        correctamente antes de enviar el formulario.
                    </small>
                </fieldset>

                <fieldset>
                    <legend>Detalles del servicio</legend>

                    <p>
                        Selecciona el servicio que necesitas y explica
                        brevemente qué sucede con tu computadora.
                    </p>

                    <div class="form-group">
                        <label for="tipo">Tipo de servicio</label>
                        <select id="tipo" name="tipo" required>
                            <option value="">Selecciona...</option>
                            <option value="diagnostico">Diagnóstico</option>
                            <option value="mantenimiento">Mantenimiento preventivo</option>
                            <option value="pasta">Cambio de pasta térmica</option>
                            <option value="instalacion">Instalación de Windows</option>
                            <option value="upgrade">Upgrade de hardware</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción del problema</label>
                        <textarea id="descripcion" name="descripcion" rows="5" required placeholder="Describe los síntomas, desde cuándo ocurre, etc."></textarea>
                    </div>

                    <p>
                        Para facilitar la evaluación, puedes mencionar
                        aspectos como los siguientes:
                    </p>

                    <ul>
                        <li>Qué problema presenta la computadora.</li>
                        <li>Desde cuándo comenzó a ocurrir.</li>
                        <li>Si sucede constantemente o de manera ocasional.</li>
                        <li>Si aparecen mensajes de error.</li>
                        <li>Si realizaste algún cambio reciente en el equipo.</li>
                    </ul>

                    <div class="form-group">
                        <label for="urgencia">Nivel de urgencia (1 = baja · 5 = alta)</label>
                        <input type="range" id="urgencia" name="urgencia" min="1" max="5" value="3">
                        <small>
                            Selecciona un valor de acuerdo con la importancia
                            que tiene para ti la atención del problema.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="fecha">Fecha preferida</label>
                        <input type="date" id="fecha" name="fecha_preferida">
                        <small>
                            Indica la fecha que prefieres para recibir atención.
                        </small>
                    </div>
                </fieldset>

                <section>
                    <h3>Revisión antes del envío</h3>

                    <p>
                        Antes de enviar tu solicitud, comprueba que la
                        información proporcionada sea correcta.
                    </p>

                    <ul>
                        <li>El nombre completo está escrito correctamente.</li>
                        <li>El correo electrónico no contiene errores.</li>
                        <li>El tipo de servicio corresponde a tu necesidad.</li>
                        <li>La descripción explica claramente el problema.</li>
                        <li>El nivel de urgencia representa tu situación.</li>
                    </ul>
                </section>

                <button type="submit" class="btn btn-primary" style="width:100%;">
                    Enviar solicitud
                </button>

                <p class="text-muted">
                    Revisa todos los datos antes de presionar el botón
                    para enviar tu solicitud.
                </p>
            </form>
        </section>

        <section class="content-box">
            <header>
                <h2>¿Qué sucede después de enviar la solicitud?</h2>
            </header>

            <p>
                La información proporcionada sirve como referencia inicial
                para conocer el servicio que necesitas.
            </p>

            <ol>
                <li>
                    <strong>Recepción:</strong>
                    se envía la información registrada en el formulario.
                </li>
                <li>
                    <strong>Revisión:</strong>
                    se analiza la descripción del problema y el tipo
                    de servicio seleccionado.
                </li>
                <li>
                    <strong>Contacto:</strong>
                    se utilizan los datos proporcionados para dar seguimiento
                    a la solicitud, según el funcionamiento del servicio.
                </li>
                <li>
                    <strong>Evaluación:</strong>
                    se determina qué tipo de revisión o mantenimiento
                    puede necesitar el equipo.
                </li>
            </ol>
        </section>

        <section class="content-box">
            <header>
                <h2>Servicios disponibles</h2>
            </header>

            <article>
                <h3>Diagnóstico de computadora</h3>
                <p>
                    Identificación de posibles fallas relacionadas con
                    el hardware o el software del equipo.
                </p>
            </article>

            <article>
                <h3>Mantenimiento preventivo</h3>
                <p>
                    Revisión general y recomendaciones para conservar
                    la computadora en buenas condiciones.
                </p>
            </article>

            <article>
                <h3>Cambio de pasta térmica</h3>
                <p>
                    Servicio relacionado con el sistema de transferencia
                    de calor del procesador.
                </p>
            </article>

            <article>
                <h3>Instalación de Windows</h3>
                <p>
                    Preparación e instalación del sistema operativo
                    y configuración inicial.
                </p>
            </article>

            <article>
                <h3>Actualización de hardware</h3>
                <p>
                    Evaluación de posibles mejoras en los componentes
                    de una computadora.
                </p>
            </article>
        </section>

        <section class="content-box">
            <header>
                <h2>Recomendaciones importantes</h2>
            </header>

            <ul>
                <li>
                    Realiza una copia de seguridad de tus archivos importantes
                    antes de cualquier procedimiento técnico.
                </li>
                <li>
                    No compartas contraseñas personales en la descripción
                    del problema.
                </li>
                <li>
                    Evita enviar información bancaria o datos confidenciales.
                </li>
                <li>
                    Si el equipo presenta señales de daño eléctrico,
                    deja de utilizarlo y solicita una revisión especializada.
                </li>
                <li>
                    Describe los problemas con honestidad para facilitar
                    una evaluación adecuada.
                </li>
            </ul>

            <aside>
                <h3>Protección de tu información</h3>
                <p>
                    Proporciona únicamente los datos necesarios para
                    identificar y dar seguimiento a tu solicitud.
                    No incluyas contraseñas ni información privada
                    que no sea necesaria para describir la falla.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <header>
                <h2>Compromiso con la atención técnica</h2>
            </header>

            <p>
                Una solicitud bien elaborada permite comprender mejor
                las necesidades del cliente y facilita la organización
                de las actividades de diagnóstico y mantenimiento.
            </p>

            <p>
                La información inicial no sustituye una revisión técnica
                del equipo, pero constituye un punto de partida para
                identificar las posibles causas del problema.
            </p>

            <footer>
                <p class="text-muted">
                    Gracias por utilizar nuestro formulario de solicitud
                    de servicio técnico.
                </p>
            </footer>
        </section>

    </div>
</main>

@endsection
