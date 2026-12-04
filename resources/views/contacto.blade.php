
@extends('layouts.app')

@section('title', 'Contacto')
@section('meta_description', 'Formulario de contacto y soporte técnico')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / <span>Contacto</span>
        </div>
        <header>
            <h1>Contacto y Soporte</h1>
            <p>Envíanos tu consulta o solicita asistencia técnica</p>
            <p>Estamos disponibles para ayudarte con tus necesidades tecnológicas.</p>
        </header>
    </div>
</div>

<main>
<div class="container">

    <section class="grid-2">

        <article class="content-box">
            <header>
                <h2>Formulario de contacto</h2>
                <p>
                    Completa los siguientes campos para comunicarte
                    con nuestro equipo de soporte técnico.
                </p>
            </header>

            
<form method="POST" action="{{ route('contacto.store') }}">
    @csrf

    <fieldset>
        <legend>Datos personales</legend>

        <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre" maxlength="100">
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono (opcional)</label>
            <input type="tel" id="telefono" name="telefono" placeholder="10 dígitos">
        </div>
    </fieldset>

    <fieldset>
        <legend>Tu mensaje</legend>

        <div class="form-group">
            <label for="asunto">Asunto</label>
            <select id="asunto" name="asunto">
                <option value="">Selecciona una opción...</option>
                <option value="instalacion">Instalación de Windows</option>
                <option value="mantenimiento">Mantenimiento preventivo</option>
                <option value="reparacion">Reparación de hardware</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <div class="form-group">
            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" required placeholder="Describe tu consulta..."></textarea>
        </div>

        <label class="checkbox-label">
            <input type="checkbox" name="newsletter" value="1">
            Deseo recibir novedades y tips
        </label>
    </fieldset>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Enviar mensaje</button>
        <button type="reset" class="btn btn-secondary">Limpiar</button>
    </div>
</form>


            <footer>
                <p>Gracias por comunicarte con nuestro equipo.</p>
            </footer>
        </article>

        <aside>
            <div class="content-box" style="margin-bottom:1.25rem;">
                <header>
                    <h2>Otras formas de contacto</h2>
                    <p>También puedes comunicarte mediante los siguientes medios.</p>
                </header>

                <address style="font-style:normal;">
                    <section>
                        <h3>Correo electrónico</h3>
                        <p>
                            <strong>Email:</strong><br>
                            <a href="mailto:soportetechfixprochih@gmail.com">soportetechfixprochih@gmail.com</a>
                        </p>
                    </section>

                    <section style="margin-top:0.8rem;">
                        <h3>Atención telefónica</h3>
                        <p>
                            <strong>Teléfono:</strong><br>
                            <a href="tel:+52614699842">+52 614 469 4862</a>
                        </p>
                    </section>

                    <section style="margin-top:0.8rem;">
                        <h3>Horario de atención</h3>
                        <p>
                            <strong>Horario:</strong><br>
                            Lunes a Viernes · 9:00 – 18:00
                        </p>
                    </section>
                </address>
            </div>

            <div class="alert alert-info">
                <span class="alert-icon">⏱️</span>
                <div>
                    Respondemos en un máximo de
                    <strong>24 horas hábiles</strong>.
                </div>
            </div>

            <div class="content-box">
                <h2>Servicios de soporte</h2>
                <p>
                    Nuestro equipo puede orientarte sobre diferentes
                    procedimientos de mantenimiento y reparación.
                </p>

                <ul>
                    <li>Diagnóstico de computadoras.</li>
                    <li>Instalación de sistemas operativos.</li>
                    <li>Mantenimiento preventivo.</li>
                    <li>Reparación de componentes.</li>
                    <li>Actualización de hardware.</li>
                </ul>
            </div>

            <div class="content-box">
                <h2>Atención al cliente</h2>
                <p>
                    Nuestro objetivo es proporcionar información clara
                    y orientación para resolver tus dudas técnicas.
                </p>
                <p>
                    Puedes utilizar el formulario para solicitar
                    información sobre cualquiera de nuestros servicios.
                </p>
            </div>
        </aside>

    </section>

    <section class="additional-information">
        <h2>¿Por qué contactar con nosotros?</h2>

        <div>
            <h3>Asesoramiento técnico</h3>
            <p>
                Recibe orientación sobre problemas relacionados
                con el funcionamiento de tu computadora.
            </p>
        </div>

        <div>
            <h3>Información de servicios</h3>
            <p>
                Consulta los servicios disponibles y conoce
                las opciones de mantenimiento para tu equipo.
            </p>
        </div>

        <div>
            <h3>Seguimiento de consultas</h3>
            <p>
                Proporciona tus datos de contacto para facilitar
                la comunicación relacionada con tu solicitud.
            </p>
        </div>
    </section>

    <footer class="content-footer">
        <p>TechFix Pro - Contacto y soporte técnico.</p>
        <p>Estamos para ayudarte con el mantenimiento de tus equipos.</p>
    </footer>

</div>
</main>

@endsection
