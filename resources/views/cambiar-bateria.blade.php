@extends('layouts.app')

@section('title', 'Cambio de Batería de Laptop')
@section('meta_description', 'Guía profesional: Cambio de Batería de Laptop')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Hardware / Cambio de Batería de Laptop</div>
        <h1>Cambio de Batería de Laptop</h1>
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
            <p>Una batería hinchada no se arregla: se reemplaza con cuidado y a tiempo.</p>
            <footer>— <cite>Consejo de taller</cite></footer>
        </blockquote>

        <hr>

        <section>
            <header>
                <h2>¿Cuándo cambiar la batería?</h2>
                <p><small>Señales de que tu batería ya cumplió su ciclo.</small></p>
            </header>
            <article>
                <h3>Síntomas de desgaste</h3>
                <p>Una batería gastada <strong>dura muy poco</strong>, se <em>descarga de golpe</em> o puede mostrar <mark>hinchazón</mark> en la carcasa del equipo.</p>
                <h4>Tipos de batería</h4>
                <p>Existen baterías <b>internas</b> (atornilladas dentro del equipo) y <i>extraíbles</i> (con seguro externo).</p>
                <h5>Compatibilidad</h5>
                <p>Verifica el <abbr title="Número de parte">P/N</abbr> impreso en la batería actual antes de comprar la nueva.</p>
                <h6>Importante</h6>
                <p>Si la batería está hinchada, <u>no la perfores ni la presiones</u>.</p>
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
            <h2>Cómo revisar la salud de tu batería</h2>
            <p>En Windows, presiona <kbd>Win</kbd> + <kbd>R</kbd>, escribe <code>cmd</code> y ejecuta el comando <code>powercfg /batteryreport</code>.</p>
            <pre><code>powercfg /batteryreport
 └── Genera un archivo HTML
      └── battery-report.html</code></pre>
            <p>Si el sistema detecta una falla, puede mostrar un mensaje como <samp>Se recomienda reemplazar la batería</samp>.</p>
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
                <caption>Batería original frente a batería genérica</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Original</th>
                        <th>Genérica</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Precio</td>
                        <td><del>Económica</del> Más costosa</td>
                        <td><ins>Más económica</ins></td>
                    </tr>
                    <tr>
                        <td>Confiabilidad</td>
                        <td>Alta</td>
                        <td><s>Alta</s> Variable</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Conclusión: prioriza la seguridad sobre el ahorro.</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>Ciclo de carga</dt>
                <dd>Una descarga y carga completa de la batería.</dd>
                <dt>Wh</dt>
                <dd>Vatios-hora, unidad que indica la capacidad de la batería.</dd>
                <dt>Batería hinchada</dt>
                <dd>Batería con gases internos que deforman su carcasa y representa un riesgo.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Cómo desecho la batería vieja?</summary>
            <p>No la tires a la basura común. Llévala a un centro de acopio de residuos electrónicos.<br>Muchas tiendas de tecnología reciben baterías usadas.</p>
        </details>

        <div class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>Si no te sientes seguro realizando esta operación, es preferible llevar el equipo a un técnico calificado. Algunas intervenciones pueden anular la garantía del fabricante.</div>
        </div>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/6636458/pexels-photo-6636458.jpeg" alt="Batería de laptop fuera de su compartimiento" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Batería interna desconectada de la tarjeta madre</figcaption>
        </figure>

        <aside>
            <h3>Dato útil</h3>
            <p>Una batería de 50 Wh que alimenta un equipo de 25 W dura aproximadamente 2 horas, es decir, <var>duración</var> = <var>Wh</var> ÷ <var>W</var>. La capacidad de una batería nueva suele ser cercana a 5 × 10<sup>4</sup> mWh, y el agua es H<sub>2</sub>O, pero nunca debe tocar la batería.</p>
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