@extends('layouts.app')

@section('title', 'Acerca del Proyecto')
@section('meta_description', 'Proyecto Final MVC - Equipo de tres')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Acerca de</div>
        <h1>Acerca del Proyecto</h1>
        <p>Proyecto Final — Equipos de tres (Modelo, Vista, Controlador)</p>
    </div>
</div>
<main>
<div class="container">
    <div class="content-box">
        <h2>Nuestra misión</h2>
        <p>Nuestro equipo de tres estudiantes desarrolló este sitio web usando el patrón de arquitectura <abbr title="Modelo-Vista-Controlador">MVC</abbr> con Laravel y Blade.</p>
        <p>El objetivo es crear una pagina web educativa que enseñe de forma clara y profesional cómo <strong>reparar computadoras</strong>, realizar <em>mantenimiento preventivo</em>, instalar Windows y solucionar las fallas comunes.</p>

        <hr>

        <h2>Roles del equipo</h2>
        <div class="card-grid" style="margin-top:1rem;">
            <div class="card">
                <div class="card-icon blue">🗄️</div>
                <h3>Modelo</h3>
                <p>Base de datos normalizada (mínimo 3 tablas), migraciones y lógica de negocio.</p>
            </div>
            <div class="card">
                <div class="card-icon green">🖼️</div>
                <h3>Vista</h3>
                <p>50+ plantillas Blade con más de 30 etiquetas HTML semánticas.</p>
            </div>
            <div class="card">
                <div class="card-icon purple">⚙️</div>
                <h3>Controlador</h3>
                <p>Comunicación entre modelo y vista, validaciones y rutas.</p>
            </div>
        </div>

        <h2>Tecnologías utilizadas</h2>
        <ul>
            <li><strong>Backend:</strong> Laravel (PHP)</li>
            <li><strong>Templates:</strong> Blade</li>
            <li><strong>Frontend:</strong> HTML5 semántico + CSS moderno</li>
            <li><strong>Base de datos:</strong> MySQL (normalizada)</li>
            <li><strong>Entorno:</strong> Laragon</li>
        </ul>

        <hr>

        <section>
            <header>
                <h2>Objetivos del proyecto</h2>
                <p><small>Metas que nos propusimos al iniciar el desarrollo.</small></p>
            </header>
            <article>
                <h3>Objetivo general</h3>
                <p>Construir un sitio web educativo con arquitectura <b>MVC</b>, <i>escalable</i> y fácil de mantener, donde cualquier persona pueda aprender <mark>reparación de computadoras</mark> paso a paso.</p>
                <h4>Objetivos específicos</h4>
                <ol>
                    <li>Diseñar una base de datos normalizada.</li>
                    <li>Crear vistas reutilizables con Blade.</li>
                    <li>Implementar controladores y rutas limpias.</li>
                    <li>Validar la información que envía el usuario.</li>
                </ol>
            </article>
        </section>

        <section>
            <h2>Cómo está organizado el proyecto</h2>
            <h5>Estructura básica de carpetas</h5>
            <pre><code>app/Models
app/Http/Controllers
resources/views
routes/web.php</code></pre>
            <p>Para crear un controlador se usa el comando <code>php artisan make:controller NombreController</code>, y para las migraciones <code>php artisan make:migration</code>.</p>
            <h6>Nota técnica</h6>
            <p>Las vistas usan la extensión <u>.blade.php</u>, lo que permite combinar HTML con directivas de Laravel. Por ejemplo, <var>$usuario</var> se imprime con llaves dobles.</p>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>MVC</dt>
                <dd>Patrón que separa los datos, la interfaz y la lógica de control.</dd>
                <dt>Blade</dt>
                <dd>Motor de plantillas de Laravel.</dd>
                <dt>Migración</dt>
                <dd>Archivo que describe cambios en la estructura de la base de datos.</dd>
            </dl>
        </section>

        <section>
            <h2>Distribución de responsabilidades</h2>
            <table>
                <caption>Resumen de tareas por rol</caption>
                <thead>
                    <tr>
                        <th>Rol</th>
                        <th>Carpeta principal</th>
                        <th>Tarea principal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Modelo</td>
                        <td><code>app/Models</code></td>
                        <td>Tablas y migraciones</td>
                    </tr>
                    <tr>
                        <td>Vista</td>
                        <td><code>resources/views</code></td>
                        <td>Plantillas Blade</td>
                    </tr>
                    <tr>
                        <td>Controlador</td>
                        <td><code>app/Http/Controllers</code></td>
                        <td>Rutas y validaciones</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total: 3 integrantes</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Recursos visuales</h2>
            <figure>
                <div class="card-icon blue">🖥️</div>
                <figcaption>Diagrama conceptual del flujo MVC: la <q>petición</q> llega al controlador, que consulta el modelo y devuelve una vista.</figcaption>
            </figure>
            <details>
                <summary>¿Por qué usamos MVC?</summary>
                <p>Separar responsabilidades facilita el trabajo en equipo, reduce errores y permite que cada integrante avance sin afectar al resto.</p>
            </details>
        </section>

        <aside>
            <h3>Dato curioso</h3>
            <p>La fórmula de la eficiencia es H<sub>2</sub>O de claridad + x<sup>2</sup> de esfuerzo.<br>Es una broma, pero el esfuerzo en equipo sí cuenta.</p>
        </aside>

        <section>
            <h2>Contacto y fechas</h2>
            <nav>
                <ul>
                    <li><a href="/">Volver al inicio</a></li>
                </ul>
            </nav>
            <p>Fecha de entrega: <time datetime="2026-12-07">7 de diciembre de 2026</time>.</p>
            <address>
                Equipo de desarrollo<br>
                Chihuahua, Chihuahua, México
            </address>
            <p><small>© Proyecto Final MVC. Todos los derechos reservados.</small></p>
            <p><span>Estado del proyecto:</span> <strong>en desarrollo</strong></p>
        </section>
    </div>
</div>
</main>

@endsection