
@extends('layouts.app')

@section('title', 'Problemas de Sobrecalentamiento')
@section('meta_description', 'Guía de diagnóstico: Problemas de Sobrecalentamiento')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Diagnóstico / Problemas de Sobrecalentamiento
        </div>
        <header>
            <h1>Problemas de Sobrecalentamiento</h1>
            <p>Identifica la causa antes de desarmar o gastar en piezas</p>
        </header>
    </div>
</div>

<main>
    <div class="container">

        <section class="content-box">
            <header>
                <h2>Introducción al sobrecalentamiento</h2>
            </header>

            <p>
                El sobrecalentamiento ocurre cuando los componentes internos
                de una computadora alcanzan temperaturas superiores a las
                recomendadas durante su funcionamiento.
            </p>

            <p>
                Este problema puede afectar el rendimiento del procesador,
                la tarjeta gráfica y otros componentes. En algunos casos,
                el sistema reduce automáticamente su velocidad para controlar
                la temperatura.
            </p>

            <p>
                Si las temperaturas continúan aumentando, el equipo puede
                presentar bloqueos, apagados inesperados o dificultades
                para ejecutar determinados programas.
            </p>

            <aside>
                <h3>Importancia del diagnóstico</h3>
                <p>
                    No todos los problemas de rendimiento están relacionados
                    con la temperatura. Es importante identificar los síntomas
                    y revisar las posibles causas antes de realizar reparaciones.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <h2>Preguntas clave para el diagnóstico</h2>

            <p>
                Antes de realizar cualquier revisión, recopila información
                sobre el comportamiento del equipo. Estas preguntas ayudan
                a identificar cuándo y bajo qué circunstancias aparece la falla.
            </p>

            <ul>
                <li>¿Cuándo empezó exactamente el problema?</li>
                <li>¿Hubo algún cambio reciente (nuevo software, actualización, golpe, derrame)?</li>
                <li>¿El problema es intermitente o constante?</li>
                <li>¿Aparecen mensajes de error, pitidos o luces?</li>
                <li>¿El equipo se calienta más de lo normal?</li>
            </ul>

            <h3>Información adicional que conviene recopilar</h3>

            <ul>
                <li>Modelo y fabricante de la computadora.</li>
                <li>Antigüedad aproximada del equipo.</li>
                <li>Programas que se estaban ejecutando cuando apareció el problema.</li>
                <li>Temperaturas registradas durante el funcionamiento.</li>
                <li>Frecuencia con la que ocurren los apagados o bloqueos.</li>
            </ul>
        </section>

        <section class="content-box">
            <h2>Pruebas básicas recomendadas</h2>

            <p>
                Las siguientes comprobaciones permiten recopilar información
                y descartar algunas causas comunes sin realizar modificaciones
                físicas en los componentes.
            </p>

            <ol class="steps">
                <li>
                    Reinicia en Modo Seguro y comprueba si el problema persiste.
                    Esto permite observar si determinados programas o servicios
                    están relacionados con el comportamiento del sistema.
                </li>
                <li>
                    Escucha los pitidos del BIOS (beep codes) y consúltalos
                    según el fabricante. Los códigos pueden proporcionar
                    información sobre determinados errores de hardware.
                </li>
                <li>
                    Prueba con otro cargador / cable de corriente / toma de corriente.
                    Utiliza únicamente accesorios compatibles y en buen estado.
                </li>
                <li>
                    Desconecta todos los periféricos externos y prueba de nuevo.
                    Algunos dispositivos conectados pueden provocar conflictos
                    o problemas de funcionamiento.
                </li>
                <li>
                    Revisa temperaturas y uso de recursos con HWMonitor,
                    Task Manager o Resource Monitor. Compara los valores
                    registrados con las especificaciones del fabricante.
                </li>
            </ol>

            <h3>Observaciones durante las pruebas</h3>

            <ul>
                <li>Comprueba si los ventiladores producen ruidos inusuales.</li>
                <li>Observa si el rendimiento disminuye cuando aumenta la temperatura.</li>
                <li>Identifica si el problema aparece al ejecutar aplicaciones exigentes.</li>
                <li>Registra los mensajes de error que muestra el sistema.</li>
            </ul>
        </section>

        <section class="content-box">
            <h2>Causas frecuentes</h2>

            <p>
                Existen diferentes factores que pueden provocar fallas
                relacionadas con la temperatura o el funcionamiento general
                de una computadora.
            </p>

            <dl>
                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Sobrecalentamiento
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Pasta térmica seca, ventiladores obstruidos, polvo acumulado,
                    pasta mal aplicada.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Pantalla azul (BSOD)
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Drivers corruptos, memoria RAM defectuosa, disco duro fallando,
                    sobrecalentamiento extremo.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    No enciende
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Fuente de poder, batería agotada, placa madre, botón de encendido,
                    cortocircuito.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Lentitud extrema
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Disco lleno, malware, falta de RAM, disco mecánico antiguo,
                    demasiados programas al inicio.
                </dd>
            </dl>
        </section>

        <section class="content-box">
            <h2>Software de diagnóstico recomendado</h2>

            <p>
                Las herramientas de diagnóstico permiten consultar información
                sobre los componentes y detectar posibles problemas de
                funcionamiento.
            </p>

            <ul>
                <li>
                    <strong>MemTest86</strong> — prueba exhaustiva de la memoria RAM.
                    Permite identificar posibles errores relacionados con la memoria.
                </li>
                <li>
                    <strong>CrystalDiskInfo</strong> — estado de salud del disco (SMART).
                    Muestra información relacionada con las unidades de almacenamiento.
                </li>
                <li>
                    <strong>HWMonitor / Core Temp</strong> — temperaturas y voltajes
                    en tiempo real. Facilitan la supervisión de los componentes.
                </li>
                <li>
                    <strong>FurMark / Prime95</strong> — pruebas de estrés de GPU y CPU.
                    Son herramientas utilizadas para evaluar el comportamiento
                    de los componentes bajo cargas elevadas.
                </li>
            </ul>

            <aside>
                <h3>Precaución con las pruebas de estrés</h3>
                <p>
                    Las pruebas de estrés pueden elevar considerablemente
                    la temperatura de los componentes. No deben utilizarse
                    cuando el equipo ya presenta sobrecalentamiento,
                    apagados inesperados o problemas de refrigeración.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <h2>Señales de alerta de temperatura elevada</h2>

            <p>
                Algunas señales pueden indicar que el sistema de refrigeración
                no está funcionando correctamente.
            </p>

            <ul>
                <li>Ventiladores que funcionan constantemente a velocidades elevadas.</li>
                <li>Disminución notable del rendimiento durante tareas exigentes.</li>
                <li>Apagados inesperados durante el uso.</li>
                <li>Temperaturas superiores a las especificaciones del fabricante.</li>
                <li>Ruidos anormales provenientes del sistema de ventilación.</li>
                <li>Calor excesivo en determinadas zonas de la computadora.</li>
            </ul>

            <p>
                Es importante considerar que los valores normales de temperatura
                dependen del modelo del procesador, la tarjeta gráfica,
                el sistema de refrigeración y las condiciones ambientales.
            </p>
        </section>

        <section class="content-box">
            <h2>Medidas preventivas</h2>

            <p>
                Un mantenimiento adecuado ayuda a reducir la acumulación
                de polvo y favorece el funcionamiento del sistema de refrigeración.
            </p>

            <ol>
                <li>Coloca la computadora en una superficie estable y ventilada.</li>
                <li>Evita bloquear las entradas y salidas de aire.</li>
                <li>Mantén el área de trabajo limpia y libre de polvo excesivo.</li>
                <li>Supervisa periódicamente las temperaturas del equipo.</li>
                <li>Mantén actualizados los controladores correspondientes.</li>
                <li>Realiza revisiones preventivas de acuerdo con las recomendaciones del fabricante.</li>
            </ol>

            <h3>Hábitos que ayudan a conservar el equipo</h3>

            <p>
                También es recomendable evitar utilizar computadoras portátiles
                sobre superficies que bloqueen sus entradas de ventilación.
                Una buena circulación de aire contribuye a mantener temperaturas
                de funcionamiento adecuadas.
            </p>
        </section>

        <section class="content-box">
            <h2>¿Cuándo solicitar asistencia técnica?</h2>

            <p>
                Algunas situaciones requieren una revisión especializada,
                especialmente cuando el problema puede estar relacionado
                con componentes internos o conexiones eléctricas.
            </p>

            <ul>
                <li>El equipo se apaga repetidamente por temperatura elevada.</li>
                <li>Los ventiladores no funcionan correctamente.</li>
                <li>Se detectan daños físicos en los componentes.</li>
                <li>El problema continúa después de las comprobaciones básicas.</li>
                <li>Existen señales de daño eléctrico o presencia de líquido.</li>
            </ul>

            <aside>
                <h3>Seguridad durante el mantenimiento</h3>
                <p>
                    Si observas temperaturas anormales o apagados inesperados,
                    suspende las tareas exigentes y permite que el equipo se enfríe.
                    No abras la fuente de poder ni manipules componentes eléctricos
                    internos. Para revisiones que requieran desmontaje,
                    solicita ayuda de una persona capacitada.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <header>
                <h2>Conclusión</h2>
            </header>

            <p>
                El sobrecalentamiento es un problema que puede afectar
                el rendimiento, la estabilidad y la vida útil de una computadora.
                Identificar sus síntomas y analizar las posibles causas
                permite tomar decisiones más adecuadas antes de realizar
                cualquier reparación.
            </p>

            <p>
                La supervisión de temperaturas, el mantenimiento preventivo
                y el uso responsable del equipo son medidas importantes
                para conservar su funcionamiento.
            </p>

            <footer>
                <p class="text-muted">
                    Recuerda: un diagnóstico correcto es el primer paso
                    para encontrar una solución adecuada.
                </p>
            </footer>
        </section>

    </div>
</main>

@endsection
