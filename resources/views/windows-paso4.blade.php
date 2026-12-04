
@extends('layouts.app')

@section('title', 'Paso 4: Drivers y Updates')
@section('meta_description', 'Configuración post-instalación')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/instalar-windows">Windows</a> /
            Paso 4: Drivers y Updates
        </div>
        <h1>Paso 4: Drivers y Updates</h1>
        <p>Configuración post-instalación</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <header>
                <h2>Introducción</h2>
                <p>
                    Después de instalar Windows, es necesario realizar
                    algunas configuraciones para que el sistema operativo
                    funcione correctamente y pueda aprovechar los
                    componentes de hardware de la computadora.
                </p>
                <p>
                    En esta etapa se instalan los controladores,
                    se descargan las actualizaciones disponibles y se
                    preparan los programas necesarios para utilizar
                    el equipo.
                </p>
            </header>

            <section>
                <h2>¿Qué son los drivers?</h2>

                <p>
                    Los drivers o controladores son programas que permiten
                    que el sistema operativo se comunique correctamente
                    con los diferentes componentes de hardware.
                </p>

                <article>
                    <h3>Controlador de gráficos</h3>
                    <p>
                        Permite que Windows se comunique con la tarjeta
                        gráfica integrada o dedicada y aproveche sus
                        capacidades de procesamiento visual.
                    </p>
                </article>

                <article>
                    <h3>Controlador de audio</h3>
                    <p>
                        Permite el funcionamiento de los dispositivos
                        de sonido, como bocinas, audífonos y micrófonos.
                    </p>
                </article>

                <article>
                    <h3>Controlador de red</h3>
                    <p>
                        Facilita la comunicación con los adaptadores
                        Ethernet y Wi-Fi para conectarse a una red.
                    </p>
                </article>

                <article>
                    <h3>Controlador del chipset</h3>
                    <p>
                        Ayuda al sistema operativo a reconocer y
                        administrar diferentes componentes de la
                        tarjeta madre.
                    </p>
                </article>

                <aside>
                    <h3>Dato importante</h3>
                    <p>
                        Instalar controladores compatibles con el modelo
                        del equipo ayuda a mantener la estabilidad y
                        el funcionamiento adecuado de sus componentes.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Pasos a seguir</h2>

                <ol class="steps">
                    <li>
                        <strong>Conectar el equipo a Internet:</strong>
                        Conectar el equipo a Internet.
                        <p>
                            Una conexión estable permite descargar
                            actualizaciones, controladores y otros
                            componentes necesarios para completar
                            la configuración.
                        </p>
                    </li>

                    <li>
                        <strong>Instalar los controladores:</strong>
                        Instalar los drivers desde la web del fabricante
                        de la laptop/placa.
                        <p>
                            Identifica el modelo exacto de tu computadora
                            o tarjeta madre y descarga los controladores
                            correspondientes desde el sitio oficial
                            del fabricante.
                        </p>
                    </li>

                    <li>
                        <strong>Actualizar Windows:</strong>
                        Ejecutar Windows Update hasta que no queden pendientes.
                        <p>
                            Revisa las actualizaciones disponibles e
                            instala las que correspondan. Algunas
                            actualizaciones pueden requerir reiniciar
                            el equipo.
                        </p>
                    </li>

                    <li>
                        <strong>Instalar programas esenciales:</strong>
                        Instalar programas esenciales (navegador,
                        antivirus, ofimática).
                        <p>
                            Selecciona aplicaciones confiables que
                            respondan a tus necesidades y descárgalas
                            desde sus páginas oficiales.
                        </p>
                    </li>
                </ol>
            </section>

            <section>
                <div class="alert alert-warning">
                    <span class="alert-icon">⚠️</span>
                    <div>
                        <strong>Importante:</strong>
                        Realiza una <em>copia de seguridad completa</em>
                        de tus archivos antes de continuar. El proceso
                        de instalación <mark>borra</mark> los datos del
                        disco seleccionado.
                    </div>
                </div>

                <h3>Recomendaciones de seguridad</h3>

                <ul>
                    <li>Descarga los controladores desde páginas oficiales.</li>
                    <li>Comprueba que cada controlador sea compatible con tu equipo.</li>
                    <li>Evita instalar programas de procedencia desconocida.</li>
                    <li>No descargues supuestos actualizadores de drivers de sitios sospechosos.</li>
                    <li>Mantén Windows actualizado.</li>
                    <li>Reinicia el equipo cuando una actualización lo solicite.</li>
                </ul>
            </section>

            <section>
                <h2>Windows Update</h2>

                <p>
                    Windows Update es el servicio de Microsoft que permite
                    obtener actualizaciones para el sistema operativo.
                    Estas pueden incluir mejoras de seguridad,
                    correcciones de errores y controladores compatibles.
                </p>

                <article>
                    <h3>Actualizaciones de seguridad</h3>
                    <p>
                        Ayudan a corregir vulnerabilidades y proteger
                        el sistema frente a amenazas conocidas.
                    </p>
                </article>

                <article>
                    <h3>Actualizaciones de calidad</h3>
                    <p>
                        Incluyen correcciones y mejoras que contribuyen
                        a la estabilidad y funcionamiento de Windows.
                    </p>
                </article>

                <article>
                    <h3>Actualizaciones de características</h3>
                    <p>
                        Incorporan cambios y nuevas funciones dependiendo
                        de la versión de Windows instalada.
                    </p>
                </article>

                <aside>
                    <h3>Recomendación</h3>
                    <p>
                        Después de instalar actualizaciones importantes,
                        reinicia el equipo si Windows lo solicita y
                        vuelve a comprobar si existen actualizaciones
                        pendientes.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Programas esenciales después de instalar Windows</h2>

                <p>
                    Una vez que el sistema operativo y sus controladores
                    estén actualizados, puedes instalar las aplicaciones
                    que necesitas para tus actividades.
                </p>

                <ul>
                    <li>
                        <strong>Navegador web:</strong>
                        permite acceder a páginas de Internet y servicios
                        en línea.
                    </li>
                    <li>
                        <strong>Antivirus:</strong>
                        ayuda a detectar y prevenir amenazas informáticas.
                        Windows incluye Microsoft Defender.
                    </li>
                    <li>
                        <strong>Ofimática:</strong>
                        permite crear documentos, hojas de cálculo
                        y presentaciones.
                    </li>
                    <li>
                        <strong>Compresor de archivos:</strong>
                        facilita la administración de archivos comprimidos.
                    </li>
                    <li>
                        <strong>Reproductor multimedia:</strong>
                        permite reproducir diferentes formatos de audio
                        y video.
                    </li>
                </ul>
            </section>

            <section>
                <h2>Recursos útiles</h2>

                <p>
                    Consulta los siguientes recursos para obtener
                    información y herramientas relacionadas con
                    la instalación y actualización de Windows.
                </p>

                <ul>
                    <li>
                        <a href="https://www.microsoft.com/software-download/windows11" target="_blank" rel="noopener">
                            Descargar Windows 11 (sitio oficial de Microsoft)
                        </a>
                    </li>
                    <li>
                        <a href="https://support.microsoft.com/windows" target="_blank" rel="noopener">
                            Soporte técnico oficial de Windows
                        </a>
                    </li>
                    <li>
                        <a href="/windows-paso1">Paso 1 — Preparar USB booteable</a>
                    </li>
                    <li>
                        <a href="/windows-paso2">Paso 2 — Configurar BIOS/UEFI</a>
                    </li>
                    <li>
                        <a href="/windows-paso3">Paso 3 — Instalación del sistema</a>
                    </li>
                    <li>
                        <a href="/windows-paso4">Paso 4 — Drivers y actualizaciones</a>
                    </li>
                </ul>
            </section>

            <section>
                <h2>Preguntas frecuentes</h2>

                <details>
                    <summary>¿Qué es un USB booteable?</summary>
                    <p>
                        Es una memoria USB preparada con los archivos
                        de instalación del sistema operativo, capaz de
                        iniciar el proceso de instalación sin depender
                        del disco duro interno.
                    </p>
                </details>

                <details>
                    <summary>¿Windows instala automáticamente los drivers?</summary>
                    <p>
                        Windows puede detectar e instalar automáticamente
                        algunos controladores mediante Windows Update.
                        Sin embargo, ciertos componentes pueden requerir
                        controladores específicos del fabricante.
                    </p>
                </details>

                <details>
                    <summary>¿Cómo puedo saber si falta un controlador?</summary>
                    <p>
                        Puedes revisar el Administrador de dispositivos
                        de Windows. Allí se muestran los componentes
                        reconocidos y aquellos que presentan problemas
                        de funcionamiento.
                    </p>
                </details>

                <details>
                    <summary>¿Es necesario instalar un antivirus adicional?</summary>
                    <p>
                        No necesariamente. Windows incluye Microsoft
                        Defender, una solución de seguridad integrada.
                        Antes de instalar otro antivirus, revisa tus
                        necesidades y evita utilizar varios programas
                        de protección en tiempo real simultáneamente.
                    </p>
                </details>

                <details>
                    <summary>¿Por qué Windows Update solicita reiniciar?</summary>
                    <p>
                        Algunas actualizaciones necesitan reiniciar
                        el sistema para completar la instalación
                        y aplicar correctamente los cambios.
                    </p>
                </details>

                <details>
                    <summary>¿Qué hago si un driver no funciona?</summary>
                    <p>
                        Comprueba que hayas descargado la versión
                        correspondiente al modelo de tu dispositivo
                        y a tu versión de Windows. Consulta el soporte
                        oficial del fabricante si el problema continúa.
                    </p>
                </details>
            </section>

            <section>
                <h2>Comprobación final del equipo</h2>

                <p>
                    Antes de considerar terminado el procedimiento,
                    realiza una revisión general del funcionamiento
                    de la computadora.
                </p>

                <ul>
                    <li>El equipo puede conectarse a Internet.</li>
                    <li>El audio funciona correctamente.</li>
                    <li>La pantalla utiliza una resolución adecuada.</li>
                    <li>Los dispositivos principales son reconocidos por Windows.</li>
                    <li>Windows Update no muestra actualizaciones pendientes importantes.</li>
                    <li>Los programas esenciales están instalados.</li>
                    <li>La computadora puede reiniciarse e iniciar normalmente.</li>
                </ul>
            </section>

            <footer>
                <h2>Finalización del paso 4</h2>

                <p>
                    Al completar esta etapa, tendrás un sistema operativo
                    configurado con sus controladores y actualizaciones
                    correspondientes.
                </p>

                <p>
                    También podrás comenzar a instalar tus aplicaciones
                    personales y organizar los archivos de acuerdo con
                    tus necesidades.
                </p>

                <p>
                    Con esto concluye el procedimiento general de
                    instalación y configuración inicial de Windows.
                </p>

                <a href="/instalar-windows">
                    Volver a la guía de instalación de Windows
                </a>
            </footer>

        </div>
    </div>
</main>

@endsection
