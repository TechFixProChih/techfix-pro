@extends('layouts.app')

@section('title', 'Reemplazar Disco Duro HDD')
@section('meta_description', 'Guía profesional: Reemplazar Disco Duro HDD')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Hardware / Reemplazar Disco Duro HDD</div>
        <h1>Reemplazar Disco Duro HDD</h1>
        <p>Procedimiento seguro para realizar este upgrade o reparación</p>
    </div>
</div>
<main>
<div class="container">
    <div class="content-box">
        <h2>Precauciones de seguridad</h2>
        <ul>
            <li>Desconecta completamente la alimentación y, si es laptop, retira la batería</li>
            <li>Usa una pulsera antiestática siempre que sea posible</li>
            <li>Trabaja sobre una superficie limpia, seca y no conductora</li>
            <li>Organiza y etiqueta los tornillos para no perderlos ni confundirlos</li>
            <li>Toma fotos durante el desarmado para recordar el orden de montaje</li>
        </ul>

        <blockquote>
            <p>Un disco que empieza a fallar avisa con ruidos; el respaldo se hace antes de que se silencie.</p>
            <footer>— <cite>Consejo de taller</cite></footer>
        </blockquote>

        <hr>

        <section>
            <header>
                <h2>¿Cuándo reemplazar el disco duro?</h2>
                <p><small>Señales de que tu HDD ya está llegando al final de su vida útil.</small></p>
            </header>
            <article>
                <h3>Síntomas de falla</h3>
                <p>Un disco dañado puede hacer <strong>ruidos de clic</strong>, volverse <em>extremadamente lento</em> o provocar <mark>pantallazos azules</mark> y archivos corruptos.</p>
                <h4>Tipos de disco</h4>
                <p>Los discos de <b>3.5 pulgadas</b> se usan en equipos de escritorio y los de <i>2.5 pulgadas</i> en laptops.</p>
                <h5>Interfaz</h5>
                <p>La mayoría usa conexión <abbr title="Serial Advanced Technology Attachment">SATA</abbr>, por lo que son intercambiables entre sí.</p>
                <h6>Importante</h6>
                <p>Haz un respaldo completo y <u>no apagues el equipo</u> mientras copias tus datos.</p>
            </article>
        </section>

        <h2>Pasos principales</h2>
        <ol class="steps">
            <li>Identifica el componente exacto y verifica compatibilidad (modelo, velocidad, factor de forma)</li>
            <li>Consulta el manual de servicio de tu equipo (especialmente en laptops)</li>
            <li>Retira el componente antiguo con cuidado, sin forzar conectores</li>
            <li>Inserta el nuevo componente asegurando la orientación correcta (muescas, llaves, etc.)</li>
            <li>Fija correctamente, vuelve a conectar cables y cierra el equipo</li>
            <li>Enciende y verifica el reconocimiento del componente en el sistema</li>
        </ol>

        <section>
            <h2>Cómo revisar la salud de tu disco</h2>
            <p>En Windows, presiona <kbd>Win</kbd> + <kbd>R</kbd>, escribe <code>cmd</code> y ejecuta el comando <code>wmic diskdrive get status</code>.</p>
            <pre><code>wmic diskdrive get status
 └── Muestra el estado del disco
      └── OK / Pred Fail</code></pre>
            <p>Si el disco falla, el equipo puede mostrar un mensaje como <samp>Disk boot failure</samp> al encender.</p>
        </section>

        <h2>Herramientas recomendadas</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Herramienta</th><th>Uso principal</th></tr></thead>
                <tbody>
                    <tr><td>Destornillador Phillips #0 y #00</td><td>Tornillos pequeños de laptops y placas</td></tr>
                    <tr><td>Palancas de plástico (spudgers)</td><td>Abrir carcasas sin rayar ni romper clips</td></tr>
                    <tr><td>Pulsera y tapete antiestático</td><td>Proteger componentes sensibles a ESD</td></tr>
                    <tr><td>Pinzas de punta fina</td><td>Conectores y cables planos difíciles</td></tr>
                </tbody>
            </table>
        </div>

        <section>
            <h2>Comparativa de opciones</h2>
            <table>
                <caption>Disco duro HDD frente a SSD</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>HDD</th>
                        <th>SSD</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Velocidad</td>
                        <td><del>Rápida</del> Más lenta</td>
                        <td><ins>Muy rápida</ins></td>
                    </tr>
                    <tr>
                        <td>Precio por GB</td>
                        <td>Bajo</td>
                        <td><s>Bajo</s> Más alto</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Conclusión: un SSD mejora mucho el rendimiento, pero un HDD ofrece más capacidad por menos dinero.</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>RPM</dt>
                <dd>Revoluciones por minuto a las que gira el plato del disco.</dd>
                <dt>Sector defectuoso</dt>
                <dd>Zona del disco que ya no puede guardar datos de forma confiable.</dd>
                <dt>Clonación</dt>
                <dd>Copia exacta del contenido de un disco a otro.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Puedo clonar mi disco viejo al nuevo?</summary>
            <p>Sí. Existen programas de clonación que copian todo el sistema sin reinstalar Windows.<br>Verifica que el disco nuevo tenga igual o mayor capacidad.</p>
        </details>

        <div class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>Si no te sientes seguro realizando esta operación, es preferible llevar el equipo a un técnico calificado. Algunas intervenciones pueden anular la garantía del fabricante.</div>
        </div>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/35147264/pexels-photo-35147264.jpeg" alt="Disco duro HDD fuera de su compartimiento" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Disco duro de 2.5 pulgadas desconectado del puerto SATA</figcaption>
        </figure>

        <aside>
            <h3>Dato útil</h3>
            <p>Un disco de 7200 RPM gira 7.2 × 10<sup>3</sup> veces por minuto. Para estimar el espacio libre, usa <var>libre</var> = <var>capacidad</var> − <var>usado</var>. Un HDD de 1 TB tiene unos 931 GB reales, y el agua (H<sub>2</sub>O) nunca debe acercarse al disco.</p>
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