
@extends('layouts.app')

@section('title', 'Mantenimiento Preventivo')
@section('meta_description', 'Guía de mantenimiento preventivo de computadoras')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/mantenimiento">Mantenimiento</a> /
            Mantenimiento Preventivo
        </div>
        <h1>Mantenimiento Preventivo</h1>
        <p>Extiende la vida útil de tu equipo con estas prácticas</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <header>
            <h2>¿Por qué es importante?</h2>
            <p>El mantenimiento preventivo evita fallas graves, mejora el rendimiento y puede ahorrarte el costo de un equipo nuevo. Una limpieza y revisión cada 6 meses marca una gran diferencia.</p>
            <p>Las computadoras necesitan revisiones periódicas para conservar sus componentes en buenas condiciones. El polvo, las temperaturas elevadas, los programas innecesarios y la falta de actualizaciones pueden afectar su funcionamiento.</p>
        </header>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/4792719/pexels-photo-4792719.jpeg" alt="Limpieza de PC" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Limpieza interna de un equipo de escritorio</figcaption>
        </figure>

        <section>
            <h2>Objetivos del mantenimiento preventivo</h2>
            <p>El propósito principal es conservar el equipo en condiciones adecuadas y reducir la posibilidad de que aparezcan problemas durante su utilización.</p>

            <ul>
                <li>Prevenir fallas en los componentes físicos.</li>
                <li>Mantener el sistema operativo actualizado.</li>
                <li>Evitar la acumulación excesiva de archivos innecesarios.</li>
                <li>Identificar problemas antes de que se conviertan en averías.</li>
                <li>Conservar un rendimiento estable.</li>
                <li>Prolongar la vida útil de la computadora.</li>
            </ul>
        </section>

        <section>
            <h2>Tipos de mantenimiento preventivo</h2>
            <p>El mantenimiento de una computadora puede dividirse en diferentes actividades dependiendo de los elementos que necesitan atención.</p>

            <article>
                <h3>Mantenimiento de hardware</h3>
                <p>Consiste en revisar y conservar los componentes físicos del equipo. Incluye la limpieza del gabinete, ventiladores, filtros de polvo, teclado, monitor y otros periféricos.</p>
            </article>

            <article>
                <h3>Mantenimiento de software</h3>
                <p>Comprende las tareas relacionadas con el sistema operativo y los programas instalados. Incluye actualizaciones, eliminación de archivos temporales y revisión de aplicaciones innecesarias.</p>
            </article>

            <article>
                <h3>Mantenimiento de seguridad</h3>
                <p>Busca proteger la información y el funcionamiento del sistema mediante actualizaciones de seguridad, copias de respaldo y herramientas de protección confiables.</p>
            </article>
        </section>

        <section>
            <h2>Actividades principales</h2>
            <p>Para mantener una computadora en buenas condiciones es recomendable realizar diferentes actividades de manera periódica.</p>

            <h3>1. Limpieza física</h3>
            <p>Retira el polvo acumulado en las superficies externas y revisa que las entradas y salidas de aire estén libres de obstrucciones.</p>

            <h3>2. Actualización del sistema</h3>
            <p>Comprueba periódicamente si existen actualizaciones disponibles para Windows y para los programas que utilizas.</p>

            <h3>3. Organización de archivos</h3>
            <p>Elimina archivos temporales que ya no sean necesarios y organiza tus documentos en carpetas para facilitar su localización.</p>

            <h3>4. Revisión de temperaturas</h3>
            <p>Comprueba que los componentes funcionen dentro de los rangos de temperatura recomendados por sus fabricantes.</p>

            <h3>5. Copias de seguridad</h3>
            <p>Realiza respaldos de tus documentos importantes en una unidad externa o en un servicio de almacenamiento confiable.</p>
        </section>

        <section>
            <h2>Calendario recomendado</h2>
            <p>El siguiente calendario permite organizar las actividades de mantenimiento durante el año. Las frecuencias son orientativas y pueden cambiar dependiendo del uso y las condiciones ambientales del equipo.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tarea</th>
                            <th>Frecuencia</th>
                            <th>Dificultad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Limpieza de polvo interno</td>
                            <td>Cada 3–6 meses</td>
                            <td><span class="badge badge-orange">Media</span></td>
                        </tr>
                        <tr>
                            <td>Actualizaciones de Windows</td>
                            <td>Semanal</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                        <tr>
                            <td>Limpieza de disco / archivos temporales</td>
                            <td>Mensual</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                        <tr>
                            <td>Cambio de pasta térmica</td>
                            <td>Cada 2–3 años</td>
                            <td><span class="badge badge-orange">Alta</span></td>
                        </tr>
                        <tr>
                            <td>Revisión de temperaturas</td>
                            <td>Mensual</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2>Herramientas para el mantenimiento</h2>
            <p>Existen herramientas físicas y programas que facilitan las tareas de mantenimiento preventivo.</p>

            <h3>Herramientas físicas</h3>
            <ul>
                <li>Paños de microfibra.</li>
                <li>Brochas suaves para electrónica.</li>
                <li>Aire comprimido diseñado para equipos electrónicos.</li>
                <li>Destornilladores adecuados para el equipo.</li>
                <li>Productos de limpieza específicos para pantallas.</li>
            </ul>

            <h3>Herramientas de software</h3>
            <ul>
                <li>Windows Update para mantener actualizado el sistema.</li>
                <li>Administrador de tareas para revisar aplicaciones y procesos.</li>
                <li>Herramientas de almacenamiento de Windows para liberar espacio.</li>
                <li>Windows Security para revisar la protección del equipo.</li>
                <li>Herramientas de diagnóstico para consultar el estado de los componentes.</li>
            </ul>
        </section>

        <aside>
            <h2>Precauciones importantes</h2>
            <p>Antes de realizar cualquier actividad de mantenimiento físico, es importante tomar medidas para evitar daños.</p>

            <ul>
                <li>Apaga completamente la computadora.</li>
                <li>Desconecta el cable de alimentación antes de limpiar el interior.</li>
                <li>No manipules componentes electrónicos con las manos húmedas.</li>
                <li>Evita utilizar líquidos directamente sobre las piezas.</li>
                <li>No fuerces conectores ni componentes.</li>
                <li>Consulta las indicaciones del fabricante.</li>
            </ul>
        </aside>

        <section>
            <h2>Señales de que necesitas mantenimiento</h2>
            <p>Algunos cambios en el comportamiento de una computadora pueden indicar que necesita una revisión.</p>

            <ul>
                <li>El equipo tarda más tiempo de lo habitual en iniciar.</li>
                <li>Los ventiladores producen ruidos inusuales.</li>
                <li>La temperatura aumenta durante tareas sencillas.</li>
                <li>El almacenamiento se encuentra casi lleno.</li>
                <li>Aparecen errores frecuentes del sistema.</li>
                <li>Los programas presentan bloqueos inesperados.</li>
            </ul>

            <p>Si estos problemas continúan, es recomendable realizar un diagnóstico para identificar su causa.</p>
        </section>

        <section>
            <h2>Errores comunes que debes evitar</h2>
            <p>Un mantenimiento incorrecto puede provocar problemas adicionales. Por eso, es importante evitar algunas prácticas.</p>

            <ol>
                <li>Ignorar las actualizaciones importantes del sistema.</li>
                <li>Eliminar archivos del sistema sin conocer su función.</li>
                <li>Utilizar programas de optimización de procedencia desconocida.</li>
                <li>Descuidar la limpieza de las entradas de ventilación.</li>
                <li>No realizar copias de seguridad de los documentos importantes.</li>
                <li>Manipular componentes sin los conocimientos necesarios.</li>
            </ol>
        </section>

        <section>
            <h2>Consejos para mantener tu computadora en buen estado</h2>
            <ul>
                <li>Coloca el equipo en una superficie estable y ventilada.</li>
                <li>Mantén ordenados los cables de alimentación y conexión.</li>
                <li>Evita bloquear los ventiladores del gabinete.</li>
                <li>Instala programas únicamente desde fuentes confiables.</li>
                <li>Realiza respaldos de tus archivos importantes.</li>
                <li>Establece un calendario de mantenimiento.</li>
                <li>Solicita ayuda técnica cuando una reparación supere tus conocimientos.</li>
            </ul>
        </section>

        <section>
            <h2>Enlaces relacionados</h2>
            <ul>
                <li><a href="/limpieza-hardware">Limpieza de hardware</a></li>
                <li><a href="/actualizaciones">Actualizaciones de software</a></li>
                <li><a href="/limpieza-disco">Limpieza de disco</a></li>
                <li><a href="/pasta-termica">Cambio de pasta térmica</a></li>
            </ul>
        </section>

        <footer>
            <h2>Conclusión</h2>
            <p>El mantenimiento preventivo es fundamental para conservar una computadora funcional, segura y eficiente. Realizar revisiones periódicas permite detectar posibles problemas, reducir el desgaste de los componentes y aprovechar mejor los recursos del equipo.</p>
            <p>La constancia y el uso de herramientas adecuadas son dos elementos importantes para conseguir buenos resultados.</p>
        </footer>

    </div>
</div>
</main>

@endsection
