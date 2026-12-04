
@extends('layouts.app')

@section('title', 'Diagnóstico de Problemas')
@section('meta_description', 'Guía de diagnóstico: Diagnóstico de Problemas')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="#">Diagnóstico</a> /
            <span>Diagnóstico de Problemas</span>
        </div>

        <header>
            <h1>Diagnóstico de Problemas</h1>
            <p>Identifica la causa antes de desarmar o gastar en piezas</p>
            <p>Guía de revisión y análisis de fallas informáticas.</p>
        </header>
    </div>
</div>

<main>
<div class="container">

    <article class="content-box">

        <section>
            <h2>Preguntas clave para el diagnóstico</h2>
            <p>
                Antes de realizar cualquier reparación, es importante
                recopilar información sobre el comportamiento del equipo.
                Esto permite identificar posibles causas y evitar
                procedimientos innecesarios.
            </p>

            <ul>
                <li>¿Cuándo empezó exactamente el problema?</li>
                <li>¿Hubo algún cambio reciente (nuevo software, actualización, golpe, derrame)?</li>
                <li>¿El problema es intermitente o constante?</li>
                <li>¿Aparecen mensajes de error, pitidos o luces?</li>
                <li>¿El equipo se calienta más de lo normal?</li>
            </ul>

            <aside>
                <h3>Importancia de la observación</h3>
                <p>
                    Registrar los síntomas facilita la identificación
                    de fallas y permite comparar el comportamiento
                    del equipo antes y después de una reparación.
                </p>
            </aside>
        </section>

        <section>
            <h2>Pruebas básicas recomendadas</h2>
            <p>
                Las siguientes comprobaciones permiten obtener información
                inicial sobre el estado del sistema y sus componentes.
            </p>

            <ol class="steps">
                <li>Reinicia en Modo Seguro y comprueba si el problema persiste</li>
                <li>Escucha los pitidos del BIOS (beep codes) y consúltalos según el fabricante</li>
                <li>Prueba con otro cargador / cable de corriente / toma de corriente</li>
                <li>Desconecta todos los periféricos externos y prueba de nuevo</li>
                <li>Revisa temperaturas y uso de recursos con HWMonitor, Task Manager o Resource Monitor</li>
            </ol>

            <div class="diagnostic-information">
                <h3>Registro de resultados</h3>
                <p>
                    Es recomendable documentar cada prueba realizada
                    y anotar los resultados obtenidos.
                </p>
                <ul>
                    <li>Comportamiento durante el encendido.</li>
                    <li>Mensajes de error detectados.</li>
                    <li>Temperaturas registradas.</li>
                    <li>Funcionamiento de los periféricos.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>Causas frecuentes</h2>
            <p>
                Algunos problemas informáticos aparecen debido al desgaste
                de componentes, errores de software o falta de mantenimiento.
            </p>

            <dl>
                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Sobrecalentamiento
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Pasta térmica seca, ventiladores obstruidos, polvo acumulado, pasta mal aplicada.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Pantalla azul (BSOD)
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Drivers corruptos, memoria RAM defectuosa, disco duro fallando, sobrecalentamiento extremo.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    No enciende
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Fuente de poder, batería agotada, placa madre, botón de encendido, cortocircuito.
                </dd>

                <dt style="font-weight:700;margin-top:0.8rem;color:var(--primary);">
                    Lentitud extrema
                </dt>
                <dd style="margin-left:0;color:var(--text-muted);">
                    Disco lleno, malware, falta de RAM, disco mecánico antiguo, demasiados programas al inicio.
                </dd>
            </dl>

            <div class="additional-information">
                <h3>Identificación de síntomas</h3>
                <p>
                    Una misma falla puede tener diferentes causas.
                    Por eso es importante analizar el conjunto de síntomas
                    antes de determinar qué componente necesita atención.
                </p>
            </div>
        </section>

        <section>
            <h2>Software de diagnóstico recomendado</h2>
            <p>
                Existen diferentes herramientas que permiten consultar
                información del hardware y comprobar el funcionamiento
                de los componentes de una computadora.
            </p>

            <ul>
                <li>
                    <strong>MemTest86</strong> — prueba exhaustiva de la memoria RAM.
                    <p>Permite detectar posibles errores relacionados con la memoria.</p>
                </li>

                <li>
                    <strong>CrystalDiskInfo</strong> — estado de salud del disco (SMART).
                    <p>Proporciona información sobre las unidades de almacenamiento.</p>
                </li>

                <li>
                    <strong>HWMonitor / Core Temp</strong> — temperaturas y voltajes en tiempo real.
                    <p>Ayuda a consultar los valores térmicos de los componentes.</p>
                </li>

                <li>
                    <strong>FurMark / Prime95</strong> — pruebas de estrés de GPU y CPU.
                    <p>Permiten evaluar el comportamiento del procesador y la tarjeta gráfica bajo supervisión técnica.</p>
                </li>
            </ul>
        </section>

        <section>
            <h2>Recomendaciones generales</h2>

            <div>
                <h3>Realizar copias de seguridad</h3>
                <p>
                    Antes de realizar procedimientos importantes,
                    procura mantener protegidos los archivos personales.
                </p>
            </div>

            <div>
                <h3>Evitar reparaciones innecesarias</h3>
                <p>
                    Identificar correctamente el origen de una falla
                    ayuda a evitar gastos en componentes que funcionan bien.
                </p>
            </div>

            <div>
                <h3>Consultar a un especialista</h3>
                <p>
                    Cuando una falla requiere conocimientos o herramientas
                    especializadas, es recomendable acudir con un técnico.
                </p>
            </div>
        </section>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>
                <strong>Importante:</strong>
                <p>
                    No todos los problemas tienen una solución inmediata.
                    Realiza las pruebas de manera ordenada y evita modificar
                    componentes sin conocer previamente la causa de la falla.
                </p>
            </div>
        </aside>

        <footer class="content-footer">
            <p>TechFix Pro - Diagnóstico y mantenimiento de computadoras.</p>
            <p>Una buena reparación comienza con un diagnóstico correcto.</p>
        </footer>

    </article>

</div>
</main>

@endsection
