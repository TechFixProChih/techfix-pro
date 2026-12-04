@extends('layouts.app')

@section('title', 'Actualizaciones de Software')
@section('meta_description', 'Guía de mantenimiento preventivo de computadoras')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / <a href="/mantenimiento">Mantenimiento</a> / Actualizaciones de Software</div>
        <h1>Actualizaciones de Software</h1>
        <p>Extiende la vida útil de tu equipo con estas prácticas</p>
    </div>
</div>
<main>
<div class="container">
    <div class="content-box">
        <h2>¿Por qué es importante?</h2>
        <p>El mantenimiento preventivo evita fallas graves, mejora el rendimiento y puede ahorrarte el costo de un equipo nuevo. Una limpieza y revisión cada 6 meses marca una gran diferencia.</p>

        <blockquote>
            <p>Un equipo desactualizado es una puerta abierta para virus, errores y lentitud.</p>
            <footer>— <cite>Principio básico de seguridad informática</cite></footer>
        </blockquote>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/4705635/pexels-photo-4705635.jpeg" alt="Limpieza de PC" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Limpieza interna de un equipo de escritorio</figcaption>
        </figure>

        <hr>

        <section>
            <header>
                <h2>Tipos de actualizaciones</h2>
                <p><small>Conoce qué se actualiza y para qué sirve cada cosa.</small></p>
            </header>
            <article>
                <h3>Actualizaciones del sistema operativo</h3>
                <p>Incluyen <strong>parches de seguridad</strong>, mejoras de rendimiento y <em>nuevas funciones</em>. En Windows se instalan desde <b>Configuración</b> → <i>Windows Update</i>.</p>
                <h4>Controladores (drivers)</h4>
                <p>Los controladores de video, red y audio deben mantenerse al día para evitar <mark>errores de compatibilidad</mark>.</p>
                <h5>Firmware y BIOS</h5>
                <p>Actualizar el <abbr title="Basic Input/Output System">BIOS</abbr> solo se recomienda cuando el fabricante lo indica, porque un error en el proceso puede dañar la tarjeta madre.</p>
                <h6>Aplicaciones de terceros</h6>
                <p>Navegadores, antivirus y suites de oficina también requieren <u>actualizaciones periódicas</u>.</p>
            </article>
        </section>

        <section>
            <h2>Cómo actualizar Windows paso a paso</h2>
            <ol>
                <li>Abre el menú Inicio y entra a <strong>Configuración</strong>.</li>
                <li>Selecciona <em>Windows Update</em>.</li>
                <li>Presiona el botón <q>Buscar actualizaciones</q>.</li>
                <li>Descarga e instala lo pendiente y reinicia el equipo.</li>
            </ol>
            <p>También puedes abrir el cuadro Ejecutar con <kbd>Win</kbd> + <kbd>R</kbd> y escribir el comando <code>ms-settings:windowsupdate</code>.</p>
            <pre><code>Configuración
 └── Windows Update
      ├── Buscar actualizaciones
      ├── Historial de actualizaciones
      └── Opciones avanzadas</code></pre>
            <p>Si ocurre un error, el sistema puede mostrar un mensaje como <samp>Error 0x80070057</samp>. En ese caso, reinicia el servicio de actualización e inténtalo de nuevo.</p>
        </section>

        <h2>Calendario recomendado</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tarea</th><th>Frecuencia</th><th>Dificultad</th></tr></thead>
                <tbody>
                    <tr><td>Limpieza de polvo interno</td><td>Cada 3–6 meses</td><td><span class="badge badge-orange">Media</span></td></tr>
                    <tr><td>Actualizaciones de Windows</td><td>Semanal</td><td><span class="badge badge-green">Fácil</span></td></tr>
                    <tr><td>Limpieza de disco / archivos temporales</td><td>Mensual</td><td><span class="badge badge-green">Fácil</span></td></tr>
                    <tr><td>Cambio de pasta térmica</td><td>Cada 2–3 años</td><td><span class="badge badge-orange">Alta</span></td></tr>
                    <tr><td>Revisión de temperaturas</td><td>Mensual</td><td><span class="badge badge-green">Fácil</span></td></tr>
                </tbody>
            </table>
        </div>

        <section>
            <h2>Comparativa de actualizar o no actualizar</h2>
            <table>
                <caption>Efectos de mantener el software al día</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Con actualizaciones</th>
                        <th>Sin actualizaciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Seguridad</td>
                        <td><ins>Protegido contra vulnerabilidades</ins></td>
                        <td><del>Expuesto a ataques</del></td>
                    </tr>
                    <tr>
                        <td>Rendimiento</td>
                        <td>Estable y optimizado</td>
                        <td><s>Fluido</s> Lento con el tiempo</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Conclusión: actualizar siempre es la mejor opción.</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>Parche</dt>
                <dd>Corrección pequeña que soluciona un error o una vulnerabilidad.</dd>
                <dt>Driver</dt>
                <dd>Software que permite que el sistema se comunique con un componente.</dd>
                <dt>Reinicio pendiente</dt>
                <dd>Estado en el que una actualización necesita reiniciar el equipo para completarse.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Qué pasa si interrumpo una actualización?</summary>
            <p>Puede quedar el sistema en un estado inestable. Espera a que termine y evita apagar el equipo durante el proceso.<br>Si ya ocurrió, reinicia y revisa el historial de actualizaciones.</p>
        </details>

        <aside>
            <h3>Dato útil</h3>
            <p>Un equipo con 8 GB de RAM necesita aproximadamente 20 GB libres para instalar una actualización grande. Recuerda que 1 GB = 10<sup>9</sup> bytes y que el espacio libre se calcula como <var>espacio_total</var> − <var>espacio_usado</var>. Para la fórmula del agua en el enfriamiento líquido, H<sub>2</sub>O.</p>
        </aside>

        <h2>Enlaces relacionados</h2>
        <ul>
            <li><a href="/limpieza-hardware">Limpieza de hardware</a></li>
            <li><a href="/actualizaciones">Actualizaciones de software</a></li>
            <li><a href="/limpieza-disco">Limpieza de disco</a></li>
            <li><a href="/pasta-termica">Cambio de pasta térmica</a></li>
        </ul>

        <nav>
            <ul>
                <li><a href="/mantenimiento">Volver a Mantenimiento</a></li>
            </ul>
        </nav>

        <section>
            <p>Última revisión de esta guía: <time datetime="2026-11-18">18 de noviembre de 2026</time>.</p>
            <address>
                Equipo de soporte técnico<br>
                Chihuahua, Chihuahua, México
            </address>
            <p><small>Esta guía es informativa y no sustituye el manual del fabricante.</small></p>
        </section>
    </div>
</div>
</main>

@endsection