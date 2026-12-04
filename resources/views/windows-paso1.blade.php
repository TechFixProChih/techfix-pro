
@extends('layouts.app')

@section('title', 'Paso 1: Preparar USB')
@section('meta_description', 'Crear un medio de instalación booteable')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/instalar-windows">Windows</a> /
            Paso 1: Preparar USB
        </div>
        <h1>Paso 1: Preparar USB</h1>
        <p>Crear un medio de instalación booteable</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <header>
                <h2>Introducción</h2>
                <p>
                    Antes de instalar Windows en una computadora, es necesario
                    preparar un medio de instalación que permita iniciar el
                    asistente del sistema operativo.
                </p>
                <p>
                    Una memoria USB booteable contiene los archivos necesarios
                    para comenzar la instalación de Windows desde el arranque
                    del equipo.
                </p>
            </header>

            <section>
                <h2>Materiales necesarios</h2>
                <p>Antes de comenzar, asegúrate de contar con los siguientes elementos:</p>

                <ul>
                    <li>Una memoria USB de al menos 8 GB.</li>
                    <li>Una computadora con conexión a internet.</li>
                    <li>Espacio suficiente para descargar la imagen ISO.</li>
                    <li>La herramienta Rufus o Media Creation Tool.</li>
                    <li>Una copia de seguridad de tus documentos importantes.</li>
                </ul>

                <aside>
                    <h3>Recomendación</h3>
                    <p>
                        Es preferible utilizar una memoria USB vacía y en buen
                        estado. Evita utilizar dispositivos que contengan
                        información importante sin haberla respaldado.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Pasos a seguir</h2>

                <ol class="steps">
                    <li>
                        <strong>Descargar la imagen ISO:</strong>
                        Descargar la ISO oficial de Windows desde Microsoft.
                        <p>
                            Selecciona la versión del sistema operativo que
                            deseas instalar y descarga el archivo correspondiente.
                        </p>
                    </li>

                    <li>
                        <strong>Obtener una herramienta de creación:</strong>
                        Descargar e instalar Rufus (o usar la Media Creation Tool).
                        <p>
                            Estas herramientas permiten preparar la memoria USB
                            para que la computadora pueda iniciar desde ella.
                        </p>
                    </li>

                    <li>
                        <strong>Configurar el dispositivo:</strong>
                        Seleccionar el USB, el esquema de partición (GPT/UEFI) y la ISO.
                        <p>
                            Comprueba cuidadosamente que hayas seleccionado la
                            memoria correcta antes de continuar.
                        </p>
                    </li>

                    <li>
                        <strong>Iniciar la preparación:</strong>
                        Iniciar el proceso y esperar a que termine.
                        <p>
                            No desconectes la memoria USB mientras la herramienta
                            está trabajando. Espera hasta que indique que el
                            procedimiento ha finalizado.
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

                <h3>Precauciones antes de comenzar</h3>
                <ul>
                    <li>Verifica que la memoria USB no contenga archivos necesarios.</li>
                    <li>Comprueba que el archivo ISO provenga de una fuente oficial.</li>
                    <li>No interrumpas el proceso de creación del medio.</li>
                    <li>Identifica correctamente el dispositivo USB seleccionado.</li>
                    <li>Conserva una copia de tus documentos importantes en otro dispositivo.</li>
                </ul>
            </section>

            <section>
                <h2>Recursos útiles</h2>

                <p>
                    Puedes consultar los siguientes recursos para obtener los
                    archivos y continuar con el procedimiento de instalación.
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
                <h2>Información adicional</h2>

                <details>
                    <summary>¿Qué es un USB booteable?</summary>
                    <p>
                        Es una memoria USB preparada con los archivos de
                        instalación del sistema operativo, capaz de iniciar
                        el proceso de instalación sin depender del disco duro interno.
                    </p>
                </details>

                <details>
                    <summary>¿Qué capacidad debe tener la memoria USB?</summary>
                    <p>
                        Para crear un medio de instalación de Windows 11,
                        Microsoft recomienda utilizar una memoria USB con
                        al menos 8 GB de capacidad.
                    </p>
                </details>

                <details>
                    <summary>¿Qué diferencia existe entre GPT y UEFI?</summary>
                    <p>
                        GPT es un esquema de particiones utilizado para organizar
                        la información de un disco. UEFI es una interfaz de
                        firmware que permite iniciar el sistema operativo y
                        administrar el proceso de arranque del equipo.
                    </p>
                </details>

                <details>
                    <summary>¿Puedo utilizar la memoria USB después?</summary>
                    <p>
                        Sí. Después de utilizarla para instalar Windows,
                        puedes volver a formatearla y utilizarla para almacenar
                        archivos, siempre que ya no necesites los archivos de
                        instalación.
                    </p>
                </details>
            </section>

            <section>
                <h2>¿Cómo saber si el USB está preparado?</h2>

                <p>
                    Antes de pasar al siguiente paso, comprueba que la
                    herramienta haya terminado correctamente y que no aparezcan
                    mensajes de error.
                </p>

                <ul>
                    <li>La herramienta indica que el proceso ha finalizado.</li>
                    <li>La memoria USB aparece correctamente en el explorador.</li>
                    <li>Los archivos de instalación están presentes en el dispositivo.</li>
                    <li>La memoria puede seleccionarse como dispositivo de arranque en un equipo compatible.</li>
                </ul>
            </section>

            <footer>
                <h2>Finalización del paso 1</h2>
                <p>
                    Una vez preparada la memoria USB, el siguiente procedimiento
                    consiste en configurar el arranque del equipo desde el
                    dispositivo de instalación.
                </p>
                <p>
                    Continúa con el paso 2 para conocer los aspectos básicos
                    de la configuración BIOS/UEFI.
                </p>
                <a href="/windows-paso2">Continuar al paso 2: Configurar BIOS/UEFI</a>
            </footer>

        </div>
    </div>
</main>

@endsection
