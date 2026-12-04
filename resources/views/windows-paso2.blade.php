
@extends('layouts.app')

@section('title', 'Paso 2: Configurar BIOS')
@section('meta_description', 'Entrar al firmware y cambiar el orden de arranque')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/instalar-windows">Windows</a> /
            Paso 2: Configurar BIOS
        </div>
        <h1>Paso 2: Configurar BIOS</h1>
        <p>Entrar al firmware y cambiar el orden de arranque</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <header>
                <h2>Introducción</h2>
                <p>
                    Después de preparar la memoria USB booteable, el siguiente
                    paso consiste en configurar el inicio de la computadora
                    para que pueda reconocer el dispositivo de instalación.
                </p>
                <p>
                    Esta configuración se realiza desde el firmware BIOS o
                    UEFI, que permite administrar diferentes aspectos del
                    funcionamiento inicial del equipo.
                </p>
            </header>

            <section>
                <h2>¿Qué es BIOS y UEFI?</h2>

                <article>
                    <h3>BIOS</h3>
                    <p>
                        BIOS es un sistema de firmware tradicional que se
                        encarga de inicializar los componentes principales
                        de la computadora y comenzar el proceso de arranque.
                    </p>
                </article>

                <article>
                    <h3>UEFI</h3>
                    <p>
                        UEFI es una interfaz de firmware más moderna que
                        permite administrar el inicio del sistema operativo
                        y ofrece características adicionales de configuración
                        y seguridad.
                    </p>
                </article>

                <aside>
                    <h3>Dato importante</h3>
                    <p>
                        La apariencia y las opciones disponibles pueden variar
                        dependiendo del fabricante de la computadora y de la
                        versión del firmware instalada.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Teclas utilizadas para ingresar al firmware</h2>

                <p>
                    Algunos fabricantes utilizan teclas diferentes para
                    acceder a la configuración BIOS/UEFI.
                </p>

                <ul>
                    <li><strong>F2:</strong> utilizada en numerosos equipos.</li>
                    <li><strong>Delete (Del):</strong> frecuente en computadoras de escritorio.</li>
                    <li><strong>Esc:</strong> puede abrir un menú de inicio o acceso a otras opciones.</li>
                    <li><strong>F10:</strong> utilizada en determinados modelos.</li>
                    <li><strong>F12:</strong> suele abrir el menú de selección de arranque.</li>
                </ul>

                <p>
                    Consulta el manual del fabricante para identificar la
                    tecla correspondiente a tu modelo.
                </p>
            </section>

            <section>
                <h2>Pasos a seguir</h2>

                <ol class="steps">
                    <li>
                        <strong>Reiniciar el equipo:</strong>
                        Reiniciar el equipo y pulsar la tecla del fabricante
                        (F2, Del, Esc, F10...).
                        <p>
                            La tecla debe presionarse durante el inicio del
                            equipo. En algunos modelos es necesario pulsarla
                            varias veces.
                        </p>
                    </li>

                    <li>
                        <strong>Localizar las opciones de arranque:</strong>
                        Navegar a la sección Boot / Startup.
                        <p>
                            Dentro del firmware busca el apartado que permite
                            consultar los dispositivos disponibles para iniciar
                            el sistema.
                        </p>
                    </li>

                    <li>
                        <strong>Identificar el dispositivo USB:</strong>
                        Colocar el USB como primer dispositivo de arranque.
                        <p>
                            Comprueba que el dispositivo seleccionado
                            corresponda a la memoria USB preparada en el paso
                            anterior.
                        </p>
                    </li>

                    <li>
                        <strong>Guardar los cambios:</strong>
                        Guardar cambios y salir (normalmente F10).
                        <p>
                            Si aparece una ventana de confirmación, revisa
                            las modificaciones antes de aceptarlas.
                        </p>
                    </li>
                </ol>
            </section>

            <section>
                <div class="alert alert-warning">
                    <span class="alert-icon">⚠️</span>
                    <div>
                        <strong>Importante:</strong>
                        Realiza una <em>copia de seguridad completa</em> de tus
                        archivos antes de continuar. El proceso de instalación
                        <mark>borra</mark> los datos del disco seleccionado.
                    </div>
                </div>

                <h3>Precauciones al modificar la BIOS/UEFI</h3>

                <ul>
                    <li>No cambies opciones que desconozcas.</li>
                    <li>Evita modificar los voltajes o frecuencias del procesador.</li>
                    <li>No restablezcas la configuración del firmware sin conocer sus consecuencias.</li>
                    <li>Identifica correctamente la memoria USB.</li>
                    <li>Consulta el manual del fabricante si tienes dudas.</li>
                    <li>Si el equipo pertenece a una institución o empresa, solicita autorización antes de modificar su configuración.</li>
                </ul>
            </section>

            <section>
                <h2>Opciones importantes del menú de arranque</h2>

                <article>
                    <h3>Boot Order</h3>
                    <p>
                        Permite consultar y organizar el orden en el que la
                        computadora intenta iniciar desde los dispositivos
                        disponibles.
                    </p>
                </article>

                <article>
                    <h3>Boot Menu</h3>
                    <p>
                        Es un menú que permite seleccionar temporalmente
                        desde qué dispositivo iniciar sin modificar
                        permanentemente el orden de arranque.
                    </p>
                </article>

                <article>
                    <h3>Secure Boot</h3>
                    <p>
                        Es una característica de seguridad de UEFI que ayuda
                        a comprobar que los componentes utilizados durante
                        el inicio sean confiables.
                    </p>
                    <p>
                        No es necesario desactivarla automáticamente.
                        Comprueba primero los requisitos del medio de
                        instalación y las indicaciones oficiales.
                    </p>
                </article>
            </section>

            <section>
                <h2>Recursos útiles</h2>

                <p>
                    Consulta los siguientes recursos para continuar con
                    la preparación e instalación de Windows.
                </p>

                <ul>
                    <li>
                        <a href="https://www.microsoft.com/software-download/windows11" target="_blank" rel="noopener">
                            Descargar Windows 11 (sitio oficial de Microsoft)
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
                        Es una memoria USB preparada con los archivos de
                        instalación del sistema operativo, capaz de iniciar
                        el proceso de instalación sin depender del disco duro
                        interno.
                    </p>
                </details>

                <details>
                    <summary>¿Qué sucede si no puedo ingresar a la BIOS?</summary>
                    <p>
                        La tecla de acceso puede variar según el fabricante.
                        Consulta el manual de tu computadora para identificar
                        el procedimiento correcto.
                    </p>
                </details>

                <details>
                    <summary>¿Qué hago si la memoria USB no aparece?</summary>
                    <p>
                        Comprueba que la memoria esté correctamente conectada
                        y que haya sido preparada de manera adecuada.
                        También puedes consultar la documentación del
                        fabricante para conocer las opciones de arranque
                        disponibles.
                    </p>
                </details>

                <details>
                    <summary>¿Es necesario modificar todas las opciones de BIOS?</summary>
                    <p>
                        No. Para este procedimiento solamente necesitas
                        identificar el dispositivo de arranque. Evita
                        modificar configuraciones adicionales si no conoces
                        su función.
                    </p>
                </details>

                <details>
                    <summary>¿Qué diferencia existe entre Boot Menu y Boot Order?</summary>
                    <p>
                        Boot Menu permite elegir un dispositivo para iniciar
                        en ese momento, mientras que Boot Order establece
                        el orden general en el que el firmware busca un
                        dispositivo de arranque.
                    </p>
                </details>
            </section>

            <section>
                <h2>Comprobación antes de continuar</h2>

                <p>
                    Antes de pasar al siguiente procedimiento, verifica
                    los siguientes puntos:
                </p>

                <ul>
                    <li>La memoria USB está conectada correctamente.</li>
                    <li>Has identificado el menú de arranque.</li>
                    <li>El dispositivo USB aparece entre las opciones disponibles.</li>
                    <li>Los cambios realizados fueron revisados antes de guardarlos.</li>
                    <li>La computadora puede continuar con el proceso de inicio.</li>
                </ul>
            </section>

            <footer>
                <h2>Finalización del paso 2</h2>

                <p>
                    Una vez identificadas las opciones de arranque y
                    configurado el dispositivo correspondiente, puedes
                    continuar con el procedimiento de instalación.
                </p>

                <p>
                    En el siguiente paso conocerás cómo iniciar el asistente
                    de Windows y realizar la instalación del sistema operativo.
                </p>

                <a href="/windows-paso3">
                    Continuar al paso 3: Instalación del sistema
                </a>
            </footer>

        </div>
    </div>
</main>

@endsection
