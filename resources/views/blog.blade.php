@extends('layouts.app')

@section('title', 'Blog de Reparaciones')
@section('meta_description', 'Artículos y consejos de reparación')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Blog</div>
        <h1>Blog de Reparaciones</h1>
        <p>Consejos prácticos basados en experiencia real</p>
    </div>
</div>
<main>
<div class="container">
    <div class="content-box">
        <article>
            <h2>El mantenimiento regular te ahorra dinero</h2>
            <p class="text-muted">Publicado el <time datetime="2026-11-10">10 de Noviembre 2026</time></p>
            <p>Una limpieza interna y un cambio de pasta térmica a tiempo pueden evitar que tengas que comprar un equipo nuevo. El polvo y el calor son los enemigos silenciosos de cualquier computadora.</p>
            <h3>Puntos clave</h3>
            <ul>
                <li>Revisa las temperaturas de CPU y GPU al menos una vez al mes</li>
                <li>No ignores ruidos extraños del ventilador</li>
                <li>Mantén el sistema operativo y los drivers actualizados</li>
                <li>Haz copias de seguridad periódicas de tus datos importantes</li>
            </ul>

            <blockquote>
                <p>Un equipo que se revisa a tiempo casi nunca llega al taller.</p>
                <footer>— <cite>Consejo de taller</cite></footer>
            </blockquote>

            <hr>

            <section>
                <header>
                    <h2>Por qué importa el mantenimiento</h2>
                    <p><small>Hábitos simples que alargan la vida de tu computadora.</small></p>
                </header>
                <h4>Los enemigos silenciosos</h4>
                <p>El <strong>polvo</strong>, el <em>calor</em> y la <mark>pasta térmica seca</mark> son las causas más comunes de sobrecalentamiento en una <abbr title="Central Processing Unit">CPU</abbr>.</p>
                <h5>Señales de alerta</h5>
                <p>Si el equipo se apaga solo, se pone <b>muy lento</b> o hace <i>ruidos extraños</i>, es momento de revisarlo.</p>
                <h6>Importante</h6>
                <p>Antes de abrir el equipo, <u>desconéctalo por completo</u> de la corriente.</p>
            </section>

            <section>
                <h2>Rutina mensual paso a paso</h2>
                <ol>
                    <li>Revisa las temperaturas con un programa de monitoreo.</li>
                    <li>Limpia el polvo de ventiladores y rejillas.</li>
                    <li>Instala las actualizaciones pendientes.</li>
                    <li>Respalda tus archivos importantes.</li>
                </ol>
                <p>Para abrir el Administrador de tareas presiona <kbd>Ctrl</kbd> + <kbd>Shift</kbd> + <kbd>Esc</kbd>, o usa el comando <code>taskmgr</code> desde el cuadro Ejecutar.</p>
                <pre><code>Administrador de tareas
 └── Rendimiento
      ├── CPU
      └── GPU</code></pre>
                <p>Si hay un problema de temperatura, la BIOS puede mostrar un mensaje como <samp>CPU Over Temperature Error</samp>.</p>
            </section>

            <section>
                <h2>Calendario de mantenimiento</h2>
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
                                <td>Revisar temperaturas</td>
                                <td>Mensual</td>
                                <td><span>Fácil</span></td>
                            </tr>
                            <tr>
                                <td>Limpieza de polvo</td>
                                <td>Cada 3–6 meses</td>
                                <td><span>Media</span></td>
                            </tr>
                            <tr>
                                <td>Cambio de pasta térmica</td>
                                <td>Cada 2–3 años</td>
                                <td><span>Alta</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3">Total: 3 tareas principales</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section>
                <h2>Comparativa de enfoques</h2>
                <table>
                    <caption>Mantenimiento preventivo frente a reparación</caption>
                    <thead>
                        <tr>
                            <th>Aspecto</th>
                            <th>Preventivo</th>
                            <th>Correctivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Costo</td>
                            <td><ins>Bajo</ins></td>
                            <td><del>Bajo</del> Alto</td>
                        </tr>
                        <tr>
                            <td>Riesgo de perder datos</td>
                            <td>Mínimo</td>
                            <td><s>Mínimo</s> Elevado</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Glosario rápido</h2>
                <dl>
                    <dt>Pasta térmica</dt>
                    <dd>Compuesto que mejora la transferencia de calor entre la CPU y el disipador.</dd>
                    <dt>Respaldo</dt>
                    <dd>Copia de tus archivos guardada en otro dispositivo o en la nube.</dd>
                    <dt>Driver</dt>
                    <dd>Software que permite al sistema comunicarse con un componente.</dd>
                </dl>
            </section>

            <details>
                <summary>¿Con qué frecuencia debo respaldar mis datos?</summary>
                <p>Lo ideal es hacerlo cada semana si trabajas con archivos importantes.<br>Guarda al menos una copia fuera de tu computadora.</p>
            </details>

            <figure style="margin:1.2rem 0;">
                <img src="https://images.pexels.com/photos/31854238/pexels-photo-31854238.jpeg" alt="Limpieza interna de una computadora" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
                <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Limpieza interna con aire comprimido</figcaption>
            </figure>
        </article>
        <aside style="margin-top:1.5rem;">
            <h3>Artículos relacionados</h3>
            <ul>
                <li><a href="/articulo-ssd">Cómo elegir un SSD</a></li>
                <li><a href="/articulo-laptop">Cuidados del laptop</a></li>
            </ul>
            <p>Dato útil: la temperatura segura de uso suele ser menor a 80 °C, es decir, <var>temperatura</var> &lt; 80. Un ventilador a 1200 RPM da 1.2 × 10<sup>3</sup> vueltas por minuto, y el agua del enfriamiento líquido es H<sub>2</sub>O.</p>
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