
@extends('layouts.app')

@section('title', 'La PC No Enciende')
@section('meta_description', 'Guía de diagnóstico: La PC No Enciende')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Diagnóstico / La PC No Enciende
        </div>
        <h1>La PC No Enciende</h1>
        <p>Identifica la causa antes de desarmar o gastar en piezas</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <header>
            <h2>¿Qué significa que una PC no encienda?</h2>
            <p>Cuando una computadora no enciende, puede existir un problema relacionado con la alimentación eléctrica, la batería, la fuente de poder o alguno de sus componentes internos.</p>
            <p>Antes de realizar cualquier reparación, es importante identificar los síntomas y recopilar información para determinar cuál podría ser el origen de la falla.</p>
        </header>

        <section>
            <h2>Preguntas clave para el diagnóstico</h2>
            <p>Responde estas preguntas para obtener información útil sobre el comportamiento del equipo.</p>

            <ul>
                <li>¿Cuándo empezó exactamente el problema?</li>
                <li>¿Hubo algún cambio reciente (nuevo software, actualización, golpe, derrame)?</li>
                <li>¿El problema es intermitente o constante?</li>
                <li>¿Aparecen mensajes de error, pitidos o luces?</li>
                <li>¿El equipo se calienta más de lo normal?</li>
                <li>¿La computadora funcionaba correctamente antes de presentar la falla?</li>
                <li>¿El problema apareció después de una actualización?</li>
                <li>¿Se escuchan ventiladores o algún sonido al presionar el botón de encendido?</li>
            </ul>
        </section>

        <section>
            <h2>Identifica el comportamiento de tu computadora</h2>
            <p>No todas las fallas de encendido tienen los mismos síntomas. Identificar qué sucede al intentar encender el equipo permite orientar mejor el diagnóstico.</p>

            <article>
                <h3>No muestra ninguna señal de energía</h3>
                <p>La computadora no presenta luces, sonidos ni actividad de ventiladores. Esto puede relacionarse con la alimentación eléctrica, el cargador, la batería o la fuente de poder.</p>
            </article>

            <article>
                <h3>Enciende, pero no muestra imagen</h3>
                <p>Los ventiladores pueden funcionar y las luces permanecer encendidas, pero el monitor no muestra información. La causa podría estar relacionada con la memoria, la tarjeta gráfica, el monitor o las conexiones de video.</p>
            </article>

            <article>
                <h3>Se apaga inmediatamente</h3>
                <p>El equipo comienza a encender, pero se apaga poco después. Puede existir un problema de alimentación, temperatura o funcionamiento de algún componente.</p>
            </article>

            <article>
                <h3>Se queda en el logotipo de inicio</h3>
                <p>La computadora recibe energía, pero no consigue completar el proceso de inicio del sistema operativo. Esto puede estar relacionado con archivos de arranque, almacenamiento o actualizaciones.</p>
            </article>
        </section>

        <section>
            <h2>Pruebas básicas recomendadas</h2>
            <p>Estas comprobaciones ayudan a identificar problemas comunes sin realizar modificaciones innecesarias en el equipo.</p>

            <ol class="steps">
                <li>Reinicia en Modo Seguro y comprueba si el problema persiste.</li>
                <li>Escucha los pitidos del BIOS (beep codes) y consúltalos según el fabricante.</li>
                <li>Prueba con otro cargador / cable de corriente / toma de corriente compatible y en buen estado.</li>
                <li>Desconecta todos los periféricos externos y prueba de nuevo.</li>
                <li>Revisa temperaturas y uso de recursos con HWMonitor, Task Manager o Resource Monitor.</li>
            </ol>

            <aside>
                <h3>Importante durante las pruebas</h3>
                <p>Si detectas olor a quemado, chispas, líquido derramado o daños visibles, desconecta el equipo si puedes hacerlo de forma segura y no intentes encenderlo nuevamente. Solicita una revisión técnica.</p>
            </aside>
        </section>

        <section>
            <h2>Causas frecuentes</h2>
            <p>Una computadora puede presentar diferentes problemas dependiendo del componente afectado.</p>

            <dl>
                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">Sobrecalentamiento</dt>
                <dd style="margin-left:0;color:var(--text-muted);">Pasta térmica seca, ventiladores obstruidos, polvo acumulado, pasta mal aplicada.</dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">Pantalla azul (BSOD)</dt>
                <dd style="margin-left:0;color:var(--text-muted);">Drivers corruptos, memoria RAM defectuosa, disco duro fallando, sobrecalentamiento extremo.</dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">No enciende</dt>
                <dd style="margin-left:0;color:var(--text-muted);">Fuente de poder, batería agotada, placa madre, botón de encendido, cortocircuito.</dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">Lentitud extrema</dt>
                <dd style="margin-left:0;color:var(--text-muted);">Disco lleno, malware, falta de RAM, disco mecánico antiguo, demasiados programas al inicio.</dd>
            </dl>
        </section>

        <section>
            <h2>Problemas relacionados con la alimentación</h2>
            <p>La alimentación eléctrica es uno de los primeros aspectos que conviene revisar cuando una computadora no muestra señales de encendido.</p>

            <article>
                <h3>Cargador o adaptador de corriente</h3>
                <p>En las computadoras portátiles, un cargador dañado o incompatible puede impedir que el equipo reciba la energía necesaria para funcionar.</p>
            </article>

            <article>
                <h3>Batería</h3>
                <p>Una batería deteriorada puede ocasionar problemas de autonomía o impedir el funcionamiento normal de una computadora portátil.</p>
            </article>

            <article>
                <h3>Fuente de poder</h3>
                <p>En equipos de escritorio, la fuente de poder suministra energía a los diferentes componentes. Una falla en esta unidad puede provocar que el equipo no encienda.</p>
            </article>

            <article>
                <h3>Conexiones eléctricas</h3>
                <p>Una conexión externa defectuosa, un cable deteriorado o una toma de corriente sin suministro pueden ocasionar problemas de encendido.</p>
            </article>
        </section>

        <section>
            <h2>Software de diagnóstico recomendado</h2>
            <p>Cuando la computadora consigue iniciar, existen programas que permiten revisar el estado de sus componentes y detectar posibles problemas.</p>

            <ul>
                <li><strong>MemTest86</strong> — prueba exhaustiva de la memoria RAM.</li>
                <li><strong>CrystalDiskInfo</strong> — estado de salud del disco (SMART).</li>
                <li><strong>HWMonitor / Core Temp</strong> — temperaturas y voltajes en tiempo real.</li>
                <li><strong>FurMark / Prime95</strong> — pruebas de estrés de GPU y CPU.</li>
            </ul>

            <p>Es importante descargar estos programas desde sus sitios oficiales y utilizarlos siguiendo las indicaciones correspondientes.</p>
        </section>

        <section>
            <h2>Información que debes recopilar</h2>
            <p>Si necesitas solicitar asistencia técnica, contar con información clara puede facilitar el diagnóstico.</p>

            <ul>
                <li>Marca y modelo de la computadora.</li>
                <li>Antigüedad aproximada del equipo.</li>
                <li>Descripción de los síntomas.</li>
                <li>Fecha en la que comenzó el problema.</li>
                <li>Cambios recientes realizados en el sistema.</li>
                <li>Mensajes de error que aparecen en pantalla.</li>
                <li>Resultados de las comprobaciones básicas.</li>
            </ul>
        </section>

        <aside>
            <h2>Precauciones de seguridad</h2>
            <p>Los componentes internos de una computadora requieren una manipulación cuidadosa. Algunas partes pueden representar riesgos eléctricos incluso después de desconectar el equipo.</p>

            <ul>
                <li>No abras la fuente de poder.</li>
                <li>No manipules componentes mientras el equipo esté conectado a la corriente.</li>
                <li>No utilices cables dañados o adaptadores incompatibles.</li>
                <li>No intentes reparar componentes si no tienes los conocimientos necesarios.</li>
                <li>Evita realizar pruebas cuando existan señales de daño eléctrico.</li>
                <li>Solicita asistencia de un técnico cuando la falla no pueda identificarse mediante comprobaciones externas.</li>
            </ul>
        </aside>

        <section>
            <h2>¿Cuándo acudir con un técnico?</h2>
            <p>Algunas fallas requieren herramientas especializadas y conocimientos técnicos para determinar su origen.</p>

            <ul>
                <li>Cuando existen daños físicos visibles.</li>
                <li>Cuando el equipo presenta señales de daño eléctrico.</li>
                <li>Cuando la computadora se apaga repetidamente.</li>
                <li>Cuando existen problemas persistentes de alimentación.</li>
                <li>Cuando las pruebas básicas no permiten identificar la causa.</li>
            </ul>
        </section>

        <section>
            <h2>Recomendaciones para prevenir problemas</h2>
            <ol>
                <li>Mantén limpia la computadora y sus entradas de ventilación.</li>
                <li>Utiliza cargadores y cables compatibles.</li>
                <li>Evita las interrupciones eléctricas siempre que sea posible.</li>
                <li>Instala actualizaciones del sistema desde fuentes oficiales.</li>
                <li>Realiza copias de seguridad de tus documentos importantes.</li>
                <li>Revisa periódicamente el estado general del equipo.</li>
            </ol>
        </section>

        <footer>
            <h2>Conclusión</h2>
            <p>Cuando una computadora no enciende, lo más importante es identificar los síntomas antes de realizar cualquier reparación. Un diagnóstico ordenado permite reducir errores, evitar gastos innecesarios y determinar cuándo es necesaria la ayuda de un especialista.</p>
            <p>Recuerda que la seguridad del usuario y del equipo siempre debe ser la prioridad.</p>
        </footer>

    </div>
</div>
</main>

@endsection
