@extends('layouts.app')

@section('title', 'Cómo Cambiar la Memoria RAM')
@section('meta_description', 'Guía profesional: Cómo Cambiar la Memoria RAM')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Hardware / Cómo Cambiar la Memoria RAM</div>
        <h1>Cómo Cambiar la Memoria RAM</h1>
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
            <p>Una memoria RAM bien asentada se oye: el clic de los seguros te avisa que ya está lista.</p>
            <footer>— <cite>Consejo de taller</cite></footer>
        </blockquote>

        <hr>

        <section>
            <header>
                <h2>¿Cuándo cambiar o ampliar la RAM?</h2>
                <p><small>Señales de que tu equipo necesita más memoria.</small></p>
            </header>
            <article>
                <h3>Síntomas de poca memoria</h3>
                <p>Si el equipo se pone <strong>muy lento</strong> al abrir varios programas, se <em>congela</em> con frecuencia o muestra <mark>pantallazos azules</mark>, puede que la RAM sea insuficiente o esté fallando.</p>
                <h4>Tipos de memoria</h4>
                <p>Las más comunes son <b>DDR4</b> y <i>DDR5</i> en equipos de escritorio, y los módulos <b>SO-DIMM</b> en laptops.</p>
                <h5>Compatibilidad</h5>
                <p>La <abbr title="Memoria de Acceso Aleatorio">RAM</abbr> debe coincidir con el tipo, la velocidad y la capacidad máxima que soporta la tarjeta madre.</p>
                <h6>Importante</h6>
                <p>No mezcles módulos de <u>tipos distintos</u> (por ejemplo DDR4 con DDR5): no son compatibles entre sí.</p>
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
            <h2>Cómo revisar tu memoria actual</h2>
            <p>En Windows, presiona <kbd>Win</kbd> + <kbd>R</kbd>, escribe <code>cmd</code> y ejecuta el comando <code>wmic memorychip get capacity,speed</code>.</p>
            <pre><code>wmic memorychip get capacity,speed
 └── Muestra la capacidad de cada módulo
      └── Y su velocidad en MHz</code></pre>
            <p>Si la memoria está mal colocada, el equipo puede emitir pitidos o mostrar un mensaje como <samp>Memory not detected</samp> al encender.</p>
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
                <caption>Un módulo grande frente a dos módulos (doble canal)</caption>
                <thead>
                    <tr>
                        <th>Aspecto</th>
                        <th>Un módulo</th>
                        <th>Dos módulos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Rendimiento</td>
                        <td><del>Máximo</del> Menor ancho de banda</td>
                        <td><ins>Mayor ancho de banda</ins></td>
                    </tr>
                    <tr>
                        <td>Ampliación futura</td>
                        <td>Más fácil: queda una ranura libre</td>
                        <td><s>Más fácil</s> Requiere reemplazar módulos</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Conclusión: dos módulos iguales suelen dar mejor rendimiento.</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <section>
            <h2>Glosario rápido</h2>
            <dl>
                <dt>DIMM</dt>
                <dd>Formato de módulo de memoria usado en equipos de escritorio.</dd>
                <dt>SO-DIMM</dt>
                <dd>Versión más pequeña del módulo, usada en laptops.</dd>
                <dt>Doble canal</dt>
                <dd>Configuración que usa dos módulos a la vez para aumentar la velocidad de acceso.</dd>
            </dl>
        </section>

        <details>
            <summary>¿Cuánta RAM necesito?</summary>
            <p>Para uso básico, 8 GB es suficiente; para edición o juegos, se recomiendan 16 GB o más.<br>Revisa siempre el máximo que soporta tu equipo.</p>
        </details>

        <div class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>Si no te sientes seguro realizando esta operación, es preferible llevar el equipo a un técnico calificado. Algunas intervenciones pueden anular la garantía del fabricante.</div>
        </div>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/2588757/pexels-photo-2588757.jpeg" alt="Módulo de memoria RAM instalándose en su ranura" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Módulo de RAM alineado con la muesca de la ranura</figcaption>
        </figure>

        <aside>
            <h3>Dato útil</h3>
            <p>Una memoria DDR4 a 3200 MHz realiza 3.2 × 10<sup>9</sup> transferencias por segundo. Para calcular la memoria total, usa <var>total</var> = <var>módulos</var> × <var>capacidad</var>. Y recuerda: el agua (H<sub>2</sub>O) nunca debe acercarse a la memoria.</p>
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