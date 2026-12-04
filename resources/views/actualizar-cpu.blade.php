@extends('layouts.app')

@section('title', 'Actualizar o Cambiar CPU')
@section('meta_description', 'Guía profesional: Actualizar o Cambiar CPU')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Hardware / Actualizar o Cambiar CPU</div>
        <h1>Actualizar o Cambiar CPU</h1>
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
            <p>Un procesador se cambia una vez con calma, no dos veces con prisa.</p>
            <footer>— <cite>Consejo de taller</cite></footer>
        </blockquote>

        <hr>

        <section>
            <header>
                <h2>¿Qué es la CPU?</h2>
                <p><small>Conceptos básicos antes de empezar.</small></p>
            </header>
            <article>
                <h3>El cerebro del equipo</h3>
                <p>La <abbr title="Central Processing Unit">CPU</abbr> ejecuta las instrucciones de los programas. Su rendimiento depende de la <strong>velocidad</strong>, el <em>número de núcleos</em> y la <mark>compatibilidad con el socket</mark> de la tarjeta madre.</p>
                <h4>Marcas principales</h4>
                <p>Las dos marcas más comunes son <b>Intel</b> y <i>AMD</i>, y cada una usa sockets distintos.</p>
                <h5>Socket y chipset</h5>
                <p>El socket es la base física donde se instala el procesador; el chipset define qué modelos son compatibles.</p>
                <h6>Importante</h6>
                <p>Revisa siempre la <u>lista de CPU compatibles</u> del fabricante de tu tarjeta madre.</p>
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
            <h2>Cómo identificar tu procesador actual</h2>
            <p>En Windows, presiona <kbd>Win</kbd> + <kbd>R</kbd>, escribe el comando <code>msinfo32</code> y revisa el campo Procesador.</p>
            <pre><code>Información del sistema
 └── Resumen del sistema
      └── Procesador: (modelo y velocidad)</code></pre>
            <p>Si el equipo no enciende después del cambio, la pantalla puede mostrar un mensaje como <samp>CPU not detected</samp>. Revisa que el procesador esté bien asentado.</p>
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
                <caption>Actualizar la CPU frente a cambiar todo el equipo</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Cambiar solo la CPU</th>
                        <th>Equipo nuevo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Costo</td>
                        <td><ins>Más económico</ins></td>
                        <td><del>Barato</del> Más costoso</td>
                    </tr>
                    <tr>
                        <td>Compatibilidad</td>
                        <td>Limitada por el socket</td>
                        <td><s>Limitada</s> Total</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Conclusión: si el socket lo permite, actualizar la CPU suele ser más rentable.</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>Socket</dt>
                <dd>Base de la tarjeta madre donde se instala el procesador.</dd>
                <dt>TDP</dt>
                <dd>Potencia térmica que debe disipar el sistema de enfriamiento.</dd>
                <dt>Pasta térmica</dt>
                <dd>Compuesto que mejora la transferencia de calor entre la CPU y el disipador.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Debo cambiar la pasta térmica al instalar una CPU nueva?</summary>
            <p>Sí. Limpia los restos viejos con alcohol isopropílico y aplica una cantidad pequeña, del tamaño de un chícharo.<br>Demasiada pasta puede derramarse sobre el socket.</p>
        </details>

        <div class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>Si no te sientes seguro realizando esta operación, es preferible llevar el equipo a un técnico calificado. Algunas intervenciones pueden anular la garantía del fabricante.</div>
        </div>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/2582930/pexels-photo-2582930.jpeg" alt="Instalación de una CPU en su socket" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Procesador alineado con las marcas del socket</figcaption>
        </figure>

        <aside>
            <h3>Dato útil</h3>
            <p>Un procesador de 3.5 GHz realiza 3.5 × 10<sup>9</sup> ciclos por segundo. La temperatura segura en uso normal suele ser menor a 80 °C, y la relación se puede expresar como <var>temperatura</var> &lt; 80. En enfriamiento líquido el fluido base es H<sub>2</sub>O con aditivos.</p>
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