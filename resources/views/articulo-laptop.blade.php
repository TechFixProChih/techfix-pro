@extends('layouts.app')

@section('title', 'Cuidados del Laptop')
@section('meta_description', 'Consejos para alargar la vida de tu portátil')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Blog / Laptop</div>
        <h1>Cuidados del Laptop</h1>
    </div>
</div>
<main>
<div class="container">
    <div class="content-box">
        <p>Un laptop bien cuidado puede durar muchos más años de lo que imaginas.</p>
        <h2>Consejos prácticos</h2>
        <ul>
            <li>No bloquees las rejillas de ventilación (usa el equipo sobre superficies duras y planas)</li>
            <li>Limpia el teclado y la pantalla regularmente con productos adecuados</li>
            <li>Considera una base refrigerante si trabajas muchas horas seguidas</li>
            <li>Evita comidas y bebidas cerca del equipo</li>
            <li>No dejes que la batería se descargue al 0 % de forma habitual</li>
        </ul>

        <blockquote>
            <p>Un laptop se cuida un poco todos los días, no mucho una vez al año.</p>
            <footer>— <cite>Consejo de taller</cite></footer>
        </blockquote>

        <hr>

        <section>
            <header>
                <h2>Por qué importa el cuidado</h2>
                <p><small>Hábitos simples que alargan la vida útil de tu portátil.</small></p>
            </header>
            <article>
                <h3>Los enemigos del laptop</h3>
                <p>El <strong>calor</strong>, el <em>polvo</em> y los <mark>golpes</mark> son las principales causas de fallas en equipos portátiles.</p>
                <h4>La batería</h4>
                <p>Las baterías de <b>iones de litio</b> se desgastan con cada ciclo de carga, pero puedes <i>reducir ese desgaste</i> evitando temperaturas altas y descargas totales.</p>
                <h5>La pantalla</h5>
                <p>Límpiala con un paño de <u>microfibra</u> ligeramente húmedo, nunca con productos abrasivos.</p>
                <h6>Importante</h6>
                <p>Apaga el equipo y desconéctalo antes de limpiarlo.</p>
            </article>
        </section>

        <section>
            <h2>Rutina de limpieza paso a paso</h2>
            <ol>
                <li>Apaga el laptop y desconecta el cargador.</li>
                <li>Pasa un paño de microfibra por la pantalla y la carcasa.</li>
                <li>Sopla aire entre las teclas y por las rejillas.</li>
                <li>Revisa que los puertos estén libres de polvo.</li>
            </ol>
            <p>Para revisar la salud de la batería en Windows, abre el símbolo del sistema con <kbd>Win</kbd> + <kbd>R</kbd>, escribe <code>cmd</code> y ejecuta el comando <code>powercfg /batteryreport</code>.</p>
            <pre><code>powercfg /batteryreport
 └── Genera un archivo HTML
      └── battery-report.html</code></pre>
            <p>Si el sistema detecta un problema, puede mostrar un mensaje como <samp>Batería baja: conecte el cargador</samp>.</p>
        </section>

        <section>
            <h2>Calendario de cuidados</h2>
            <div class="table-wrap">
                <table>
                    <caption>Frecuencia recomendada de cada tarea</caption>
                    <thead>
                        <tr>
                            <th>Tarea</th>
                            <th>Frecuencia</th>
                            <th>Dificultad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Limpiar pantalla y teclado</td>
                            <td>Semanal</td>
                            <td><span>Fácil</span></td>
                        </tr>
                        <tr>
                            <td>Limpiar rejillas de ventilación</td>
                            <td>Cada 3 meses</td>
                            <td><span>Media</span></td>
                        </tr>
                        <tr>
                            <td>Revisar salud de la batería</td>
                            <td>Cada 6 meses</td>
                            <td><span>Fácil</span></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total: 3 tareas básicas</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <section>
            <h2>Comparativa de hábitos</h2>
            <table>
                <caption>Buenos y malos hábitos</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Con cuidado</th>
                        <th>Sin cuidado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Temperatura</td>
                        <td><ins>Estable y baja</ins></td>
                        <td><del>Normal</del> Sobrecalentamiento</td>
                    </tr>
                    <tr>
                        <td>Batería</td>
                        <td>Dura más años</td>
                        <td><s>Dura años</s> Se degrada pronto</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>Ciclo de carga</dt>
                <dd>Una descarga y carga completa de la batería.</dd>
                <dt>Thermal throttling</dt>
                <dd>Reducción automática de velocidad para evitar el sobrecalentamiento.</dd>
                <dt>Base refrigerante</dt>
                <dd>Accesorio con ventiladores que ayuda a disipar el calor.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Debo dejar el laptop siempre conectado al cargador?</summary>
            <p>No es lo ideal. Si lo usas casi siempre conectado, procura que la carga se mantenga entre 20 % y 80 %.<br>Muchos fabricantes incluyen una opción para limitar la carga máxima.</p>
        </details>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/4064848/pexels-photo-4064848.jpeg" alt="Laptop sobre una superficie plana y limpia" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Un laptop sobre una superficie dura mantiene sus rejillas libres</figcaption>
        </figure>

        <aside>
            <h3>Dato útil</h3>
            <p>La temperatura segura de uso suele ser menor a 80 °C, es decir, <var>temperatura</var> &lt; 80. Una batería de 50 Wh que consume 25 W dura aproximadamente 2 horas. Además, 1 GB equivale a 10<sup>9</sup> bytes y el agua del enfriamiento líquido es H<sub>2</sub>O.</p>
        </aside>

        <nav>
            <ul>
                <li><a href="/">Volver al inicio</a></li>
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