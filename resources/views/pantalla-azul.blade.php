
@extends('layouts.app')

@section('title', 'Pantalla Azul de la Muerte (BSOD)')
@section('meta_description', 'Guía de diagnóstico: Pantalla Azul de la Muerte (BSOD)')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Diagnóstico / Pantalla Azul de la Muerte (BSOD)
        </div>
        <h1>Pantalla Azul de la Muerte (BSOD)</h1>
        <p>Identifica la causa antes de desarmar o gastar en piezas</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <header>
            <h2>¿Qué es la Pantalla Azul de la Muerte?</h2>
            <p>La Pantalla Azul de la Muerte, conocida como BSOD por sus siglas en inglés, es un error crítico de Windows que aparece cuando el sistema encuentra un problema que le impide continuar funcionando de manera segura.</p>
            <p>Este tipo de error puede estar relacionado con controladores, memoria RAM, almacenamiento, actualizaciones o fallas en determinados componentes de hardware.</p>
        </header>

        <section>
            <h2>¿Por qué aparece una pantalla azul?</h2>
            <p>Windows utiliza mecanismos de protección para evitar que determinados errores críticos provoquen daños adicionales o un funcionamiento inestable del sistema.</p>

            <ul>
                <li>Controladores incompatibles o dañados.</li>
                <li>Problemas relacionados con la memoria RAM.</li>
                <li>Archivos importantes del sistema dañados.</li>
                <li>Actualizaciones que generan incompatibilidades.</li>
                <li>Problemas en unidades de almacenamiento.</li>
                <li>Fallos relacionados con determinados componentes físicos.</li>
            </ul>
        </section>

        <section>
            <h2>Preguntas clave para el diagnóstico</h2>
            <p>Antes de intentar solucionar el problema, es importante conocer cuándo aparece y qué cambios se realizaron recientemente en el equipo.</p>

            <ul>
                <li>¿Cuándo empezó exactamente el problema?</li>
                <li>¿Hubo algún cambio reciente (nuevo software, actualización, golpe, derrame)?</li>
                <li>¿El problema es intermitente o constante?</li>
                <li>¿Aparecen mensajes de error, pitidos o luces?</li>
                <li>¿El equipo se calienta más de lo normal?</li>
                <li>¿La pantalla azul aparece al iniciar Windows o mientras utilizas un programa?</li>
                <li>¿El problema comenzó después de instalar un controlador?</li>
                <li>¿La computadora se reinicia automáticamente después del error?</li>
            </ul>
        </section>

        <section>
            <h2>Información que aparece en una pantalla azul</h2>
            <p>Cuando ocurre un BSOD, Windows puede mostrar información que ayuda a identificar el origen del problema.</p>

            <article>
                <h3>Código de detención</h3>
                <p>Es una referencia que identifica el tipo de error detectado por el sistema operativo. Puede utilizarse para consultar información técnica sobre el problema.</p>
            </article>

            <article>
                <h3>Mensaje de error</h3>
                <p>Describe de manera general el problema que provocó la interrupción del funcionamiento normal de Windows.</p>
            </article>

            <article>
                <h3>Archivo relacionado</h3>
                <p>En algunos casos puede aparecer el nombre de un archivo asociado al error. Esta información puede orientar la investigación, aunque no siempre identifica por sí sola la causa exacta.</p>
            </article>
        </section>

        <section>
            <h2>Códigos de error frecuentes</h2>
            <p>Existen diferentes códigos de detención que pueden aparecer durante una falla crítica de Windows.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Descripción general</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>MEMORY_MANAGEMENT</td>
                            <td>Problema relacionado con la administración de memoria.</td>
                        </tr>
                        <tr>
                            <td>CRITICAL_PROCESS_DIED</td>
                            <td>Un proceso importante del sistema dejó de funcionar.</td>
                        </tr>
                        <tr>
                            <td>INACCESSIBLE_BOOT_DEVICE</td>
                            <td>Windows no puede acceder correctamente al dispositivo de inicio.</td>
                        </tr>
                        <tr>
                            <td>SYSTEM_THREAD_EXCEPTION_NOT_HANDLED</td>
                            <td>Un hilo del sistema generó una excepción que no pudo manejarse.</td>
                        </tr>
                        <tr>
                            <td>IRQL_NOT_LESS_OR_EQUAL</td>
                            <td>Problema relacionado con el acceso a memoria o controladores.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p>Los códigos son pistas para el diagnóstico. No significan necesariamente que un componente específico esté dañado.</p>
        </section>

        <section>
            <h2>Pruebas básicas recomendadas</h2>
            <p>Las siguientes comprobaciones permiten investigar el problema de forma ordenada.</p>

            <ol class="steps">
                <li>Reinicia en Modo Seguro y comprueba si el problema persiste.</li>
                <li>Escucha los pitidos del BIOS (beep codes) y consúltalos según el fabricante.</li>
                <li>Prueba con otro cargador / cable de corriente / toma de corriente compatible y en buen estado.</li>
                <li>Desconecta todos los periféricos externos y prueba de nuevo.</li>
                <li>Revisa temperaturas y uso de recursos con HWMonitor, Task Manager o Resource Monitor.</li>
            </ol>

            <aside>
                <h3>Recomendación</h3>
                <p>Si el equipo sigue mostrando errores críticos, evita realizar cambios innecesarios. Anota el código de detención y conserva la información que aparece en pantalla.</p>
            </aside>
        </section>

        <section>
            <h2>Causas frecuentes</h2>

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
            <h2>Software de diagnóstico recomendado</h2>
            <p>Cuando Windows puede iniciar correctamente, algunas herramientas permiten revisar el estado de los componentes y detectar posibles fallas.</p>

            <ul>
                <li><strong>MemTest86</strong> — prueba exhaustiva de la memoria RAM.</li>
                <li><strong>CrystalDiskInfo</strong> — estado de salud del disco (SMART).</li>
                <li><strong>HWMonitor / Core Temp</strong> — temperaturas y voltajes en tiempo real.</li>
                <li><strong>FurMark / Prime95</strong> — pruebas de estrés de GPU y CPU.</li>
            </ul>

            <p>Descarga las herramientas desde sus sitios oficiales y consulta sus requisitos antes de utilizarlas.</p>
        </section>

        <section>
            <h2>Herramientas integradas de Windows</h2>
            <p>Windows incluye utilidades que pueden ayudar a recopilar información sobre errores y comprobar el estado general del sistema.</p>

            <article>
                <h3>Visor de eventos</h3>
                <p>Permite consultar registros de errores y advertencias que ocurrieron durante el funcionamiento del equipo.</p>
            </article>

            <article>
                <h3>Administrador de dispositivos</h3>
                <p>Permite revisar los dispositivos instalados y detectar problemas relacionados con algunos controladores.</p>
            </article>

            <article>
                <h3>Diagnóstico de memoria de Windows</h3>
                <p>Es una utilidad integrada que permite realizar comprobaciones básicas de la memoria RAM.</p>
            </article>

            <article>
                <h3>Entorno de recuperación de Windows</h3>
                <p>Ofrece opciones de recuperación y reparación cuando el sistema operativo presenta dificultades para iniciar.</p>
            </article>
        </section>

        <section>
            <h2>¿Qué hacer después de una pantalla azul?</h2>
            <ol>
                <li>Anota el código de detención mostrado por Windows.</li>
                <li>Identifica si el error comenzó después de algún cambio reciente.</li>
                <li>Comprueba si Windows puede iniciar normalmente.</li>
                <li>Revisa si existen actualizaciones o controladores pendientes.</li>
                <li>Realiza una copia de seguridad de tus archivos importantes cuando sea posible.</li>
                <li>Solicita asistencia técnica si los errores continúan.</li>
            </ol>
        </section>

        <section>
            <h2>Cómo prevenir los errores BSOD</h2>
            <p>Aunque no todos los errores pueden evitarse, algunas prácticas ayudan a mantener un sistema más estable.</p>

            <ul>
                <li>Mantén Windows actualizado.</li>
                <li>Utiliza controladores compatibles con tu equipo.</li>
                <li>Evita instalar programas de procedencia desconocida.</li>
                <li>Mantén suficiente espacio disponible en el almacenamiento.</li>
                <li>Realiza copias de seguridad periódicas.</li>
                <li>Vigila las temperaturas del equipo.</li>
                <li>Evita modificar configuraciones avanzadas sin conocer sus efectos.</li>
            </ul>
        </section>

        <aside>
            <h2>Precauciones importantes</h2>
            <p>Un error BSOD puede estar relacionado con problemas de software o hardware. No es recomendable sustituir componentes sin contar primero con un diagnóstico.</p>
            <p>Si existen ruidos inusuales, señales de daño eléctrico o fallas físicas, detén las pruebas y solicita ayuda de un técnico especializado.</p>
        </aside>

        <footer>
            <h2>Conclusión</h2>
            <p>La Pantalla Azul de la Muerte es una señal de que Windows encontró un problema crítico. Identificar el código de detención, revisar los cambios recientes y utilizar herramientas de diagnóstico permite investigar sus posibles causas de manera organizada.</p>
            <p>Un diagnóstico correcto ayuda a evitar gastos innecesarios y permite encontrar una solución adecuada para el equipo.</p>
        </footer>

    </div>
</div>
</main>

@endsection
