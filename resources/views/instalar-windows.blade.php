
@extends('layouts.app')

@section('title', 'Guía: Instalar Windows')
@section('meta_description', 'Proceso completo de instalación desde cero')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/instalar-windows">Windows</a> /
            Guía: Instalar Windows
        </div>

        <h1>Guía: Instalar Windows</h1>
        <p>Proceso completo de instalación desde cero</p>

        <p>
            Aprende los conceptos fundamentales para preparar,
            instalar y configurar Windows en una computadora.
        </p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section class="windows-introduction">
                <h2>Introducción</h2>

                <p>
                    Windows es uno de los sistemas operativos más utilizados
                    en computadoras personales. Su instalación permite
                    configurar un entorno de trabajo desde cero o sustituir
                    una instalación anterior.
                </p>

                <p>
                    Antes de comenzar, es importante comprobar que el equipo
                    cumpla con los requisitos del sistema operativo
                    seleccionado y que todos los archivos importantes
                    estén respaldados.
                </p>
            </section>

            <section class="windows-requirements">
                <h2>Requisitos previos</h2>

                <p>
                    Para preparar una instalación se necesitan algunos
                    elementos básicos:
                </p>

                <ul>
                    <li>Una memoria USB con capacidad suficiente.</li>
                    <li>Una computadora compatible con la versión de Windows.</li>
                    <li>Una conexión a internet para descargar los archivos necesarios.</li>
                    <li>La imagen oficial del sistema operativo.</li>
                    <li>Una copia de seguridad de los documentos importantes.</li>
                </ul>

                <aside>
                    <h3>Revisa la compatibilidad</h3>
                    <p>
                        Comprueba los requisitos de hardware y las
                        especificaciones oficiales de la versión de Windows
                        que deseas instalar antes de comenzar.
                    </p>
                </aside>
            </section>

            <section class="windows-steps">
                <h2>Pasos a seguir</h2>

                <p>
                    El proceso general de instalación se divide
                    en cuatro etapas principales:
                </p>

                <ol class="steps">
                    <li>
                        Preparar un USB booteable con la ISO oficial.
                    </li>
                    <li>
                        Configurar el orden de arranque en el BIOS/UEFI.
                    </li>
                    <li>
                        Ejecutar la instalación personalizada de Windows.
                    </li>
                    <li>
                        Instalar drivers del fabricante y Windows Update.
                    </li>
                </ol>

                <article>
                    <h3>Preparación del medio de instalación</h3>
                    <p>
                        El medio de instalación contiene los archivos
                        necesarios para iniciar el asistente de Windows
                        y realizar la configuración inicial.
                    </p>
                </article>

                <article>
                    <h3>Configuración del sistema</h3>
                    <p>
                        Durante la instalación se seleccionan opciones
                        como el idioma, la distribución del teclado
                        y las preferencias regionales.
                    </p>
                </article>
            </section>

            <section class="windows-warning">
                <div class="alert alert-warning">
                    <span class="alert-icon">⚠️</span>
                    <div>
                        <strong>Importante:</strong>
                        Realiza una <em>copia de seguridad completa</em>
                        de tus archivos antes de continuar. El proceso
                        de instalación <mark>puede borrar</mark> los datos
                        del disco seleccionado, dependiendo de las
                        opciones elegidas.
                    </div>
                </div>

                <h3>Protección de tus archivos</h3>
                <p>
                    Guarda tus documentos, fotografías, proyectos
                    y demás información importante en una ubicación
                    independiente antes de realizar cambios
                    en las particiones o unidades de almacenamiento.
                </p>
            </section>

            <section class="windows-resources">
                <h2>Recursos útiles</h2>

                <p>
                    Consulta los siguientes recursos para obtener
                    los archivos oficiales y continuar con cada etapa
                    de la instalación.
                </p>

                <ul>
                    <li>
                        <a href="https://www.microsoft.com/software-download/windows11"
                           target="_blank"
                           rel="noopener">
                            Descargar Windows 11 (sitio oficial de Microsoft)
                        </a>
                    </li>

                    <li>
                        <a href="/windows-paso1">
                            Paso 1 — Preparar USB booteable
                        </a>
                    </li>

                    <li>
                        <a href="/windows-paso2">
                            Paso 2 — Configurar BIOS/UEFI
                        </a>
                    </li>

                    <li>
                        <a href="/windows-paso3">
                            Paso 3 — Instalación del sistema
                        </a>
                    </li>

                    <li>
                        <a href="/windows-paso4">
                            Paso 4 — Drivers y actualizaciones
                        </a>
                    </li>
                </ul>
            </section>

            <section class="windows-glossary">
                <h2>Conceptos importantes</h2>

                <dl>
                    <dt><strong>ISO</strong></dt>
                    <dd>
                        Archivo que contiene una copia de los datos
                        de un medio de instalación.
                    </dd>

                    <dt><strong>BIOS</strong></dt>
                    <dd>
                        Firmware que permite inicializar el hardware
                        de una computadora.
                    </dd>

                    <dt><strong>UEFI</strong></dt>
                    <dd>
                        Interfaz de firmware moderna que administra
                        el proceso de inicio del equipo.
                    </dd>

                    <dt><strong>Drivers</strong></dt>
                    <dd>
                        Controladores que permiten la comunicación
                        entre Windows y los componentes de hardware.
                    </dd>
                </dl>
            </section>

            <section class="windows-faq">
                <h2>Preguntas frecuentes</h2>

                <details>
                    <summary>¿Qué es un USB booteable?</summary>
                    <p>
                        Es una memoria USB preparada con los archivos
                        de instalación del sistema operativo, capaz
                        de iniciar el proceso de instalación sin depender
                        del disco duro interno.
                    </p>
                </details>

                <details>
                    <summary>¿Es necesario instalar los controladores?</summary>
                    <p>
                        Sí. Los controladores permiten que los componentes
                        del equipo funcionen correctamente y que Windows
                        pueda comunicarse con ellos.
                    </p>
                </details>

                <details>
                    <summary>¿Puedo conservar mis archivos?</summary>
                    <p>
                        Depende del tipo de instalación y de las opciones
                        seleccionadas. Siempre es recomendable realizar
                        una copia de seguridad antes de comenzar.
                    </p>
                </details>

                <details>
                    <summary>¿Qué debo hacer después de instalar Windows?</summary>
                    <p>
                        Comprueba las actualizaciones, instala los
                        controladores necesarios y verifica que los
                        dispositivos funcionen correctamente.
                    </p>
                </details>
            </section>

            <section class="windows-final-check">
                <h2>Comprobaciones finales</h2>

                <p>
                    Una vez terminado el proceso, revisa los siguientes
                    aspectos para comprobar que el sistema esté configurado:
                </p>

                <ul>
                    <li>Windows inicia correctamente.</li>
                    <li>Los controladores principales están instalados.</li>
                    <li>La conexión a internet funciona.</li>
                    <li>El audio y los dispositivos periféricos funcionan.</li>
                    <li>Windows Update no muestra actualizaciones pendientes importantes.</li>
                </ul>
            </section>

            <footer class="windows-conclusion">
                <h2>Conclusión</h2>

                <p>
                    Instalar Windows es un procedimiento importante
                    dentro del mantenimiento de computadoras.
                    Seguir las indicaciones, verificar la compatibilidad
                    y proteger los archivos personales ayuda a realizar
                    el proceso de manera organizada.
                </p>

                <p>
                    Después de la instalación, mantener el sistema
                    actualizado contribuye a su estabilidad y seguridad.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
