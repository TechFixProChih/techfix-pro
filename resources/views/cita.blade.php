
@extends('layouts.app')

@section('title', 'Agendar Cita')
@section('meta_description', 'Agenda una cita de reparación')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <span>Cita</span>
        </div>

        <header>
            <h1>Agendar Cita de Reparación</h1>
            <p>Solicita una cita para recibir atención técnica especializada.</p>
            <p>Completa el siguiente formulario con tus datos.</p>
        </header>
    </div>
</div>

<main>
<div class="container" style="max-width:560px;">

    <article class="content-box">

        <section>
            <h2>Solicitud de servicio técnico</h2>
            <p>
                A través de este formulario puedes solicitar una cita
                para revisar, reparar o dar mantenimiento a tu equipo.
            </p>

            <div class="appointment-info">
                <h3>Antes de agendar</h3>
                <p>
                    Verifica que tus datos de contacto sean correctos
                    para facilitar la comunicación.
                </p>
                <ul>
                    <li>Proporciona tu nombre completo.</li>
                    <li>Escribe un correo electrónico válido.</li>
                    <li>Selecciona una fecha conveniente.</li>
                    <li>Indica el servicio que necesitas.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>Formulario de cita</h2>
            <p>
                Los campos marcados como obligatorios deben completarse
                antes de enviar la solicitud.
            </p>

            <form method="POST" action="/cita">
                @csrf

                <fieldset>
                    <legend>Información personal</legend>

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" required>
                        <small>Introduce tu nombre para identificar la solicitud.</small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                        <small>Utiliza un correo electrónico de contacto.</small>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Detalles de la cita</legend>

                    <div class="form-group">
                        <label for="fecha">Fecha de la cita</label>
                        <input type="date" id="fecha" name="fecha" required>
                        <small>Selecciona el día en el que deseas recibir atención.</small>
                    </div>

                    <div class="form-group">
                        <label for="hora">Hora preferida</label>
                        <input type="time" id="hora" name="hora">
                        <small>Indica el horario que prefieres.</small>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Servicio solicitado</legend>

                    <div class="form-group">
                        <label for="servicio">Servicio</label>
                        <select id="servicio" name="servicio">
                            <option>Diagnóstico</option>
                            <option>Mantenimiento</option>
                            <option>Pasta térmica</option>
                            <option>Instalación de Windows</option>
                            <option>Upgrade de hardware</option>
                        </select>
                        <small>Selecciona el servicio técnico que necesitas.</small>
                    </div>

                    <div class="form-group">
                        <label for="notas">Notas adicionales</label>
                        <textarea id="notas" name="notas" rows="3"></textarea>
                        <small>
                            Puedes describir brevemente el problema
                            que presenta tu computadora.
                        </small>
                    </div>
                </fieldset>

                <div class="form-information">
                    <h3>Revisión de información</h3>
                    <p>
                        Antes de confirmar, verifica que todos los datos
                        proporcionados sean correctos.
                    </p>
                    <ul>
                        <li>Datos personales completos.</li>
                        <li>Fecha seleccionada correctamente.</li>
                        <li>Servicio técnico identificado.</li>
                    </ul>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Confirmar cita
                    </button>
                </div>

            </form>
        </section>

        <section class="additional-information">
            <h2>Información importante</h2>

            <div>
                <h3>Atención técnica</h3>
                <p>
                    Cada solicitud permite conocer las necesidades
                    del cliente antes de realizar el servicio.
                </p>
            </div>

            <div>
                <h3>Diagnóstico del equipo</h3>
                <p>
                    Si tu computadora presenta fallas, puedes utilizar
                    el apartado de notas para explicar los síntomas.
                </p>
            </div>

            <div>
                <h3>Confirmación</h3>
                <p>
                    La solicitud enviada contiene la información necesaria
                    para organizar la atención del servicio.
                </p>
            </div>
        </section>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>
                <strong>Nota:</strong>
                <p>
                    Proporciona información correcta para facilitar
                    el seguimiento de tu solicitud de reparación.
                </p>
            </div>
        </aside>

        <footer class="content-footer">
            <p>Servicio de atención y reparación de equipos.</p>
            <p>Gracias por confiar en nuestro servicio técnico.</p>
        </footer>

    </article>

</div>
</main>

@endsection
