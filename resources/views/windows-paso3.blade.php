
@extends('layouts.app')

@section('title', 'Paso 3: Instalación')
@section('meta_description', 'Proceso de instalación del sistema operativo')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/instalar-windows">Windows</a> /
            Paso 3: Instalación
        </div>
        <h1>Paso 3: Instalación</h1>
        <p>Proceso de instalación del sistema operativo</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <header>
                <h2>Introducción</h2>
                <p>
                    Después de preparar la memoria USB y configurar el
                    arranque desde BIOS/UEFI, es momento de comenzar con
                    la instalación del sistema operativo.
                </p>
                <p>
                    Durante este procedimiento, el asistente de Windows
                    solicitará diferentes preferencias y mostrará las
                    unidades de almacenamiento disponibles para realizar
                    la instalación.
                </p>
            </header>

            <section>
                <h2>Preparación antes de instalar Windows</h2>

                <p>
                    Antes de iniciar el proceso, es importante comprobar
                    que el equipo cumple con las condiciones necesarias
                    para realizar la instalación correctamente.
                </p>

                <ul>
                    <li>La memoria USB de instalación está preparada.</li>
                    <li>La computadora puede iniciar desde el dispositivo USB.</li>
                    <li>Se cuenta con una copia de seguridad de los archivos importantes.</li>
                    <li>El equipo permanece conectado a una fuente de alimentación estable.</li>
                    <li>Se conoce qué unidad de almacenamiento contiene los datos que se desean conservar.</li>
                </ul>

                <aside>
                    <h3>Recomendación</h3>
                    <p>
                        Si la computadora contiene información personal
                        o documentos importantes, verifica que la copia
                        de seguridad se haya realizado correctamente
                        antes de comenzar.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Pasos a seguir</h2>

                <ol class="steps">
                    <li>
                        <strong>Configurar el idioma y la región:</strong>
                        Seleccionar idioma, región y preferencias de teclado.
                        <p>
                            El asistente mostrará las opciones disponibles
                            para configurar el idioma del sistema, el formato
                            regional y la distribución del teclado.
                        </p>
                    </li>

                    <li>
                        <strong>Seleccionar el tipo de instalación:</strong>
                        Elegir la opción «Instalación personalizada».
                        <p>
                            Esta opción permite seleccionar la unidad y
                            la partición donde se instalará Windows.
                            Es importante revisar las opciones antes de
                            continuar.
                        </p>
                    </li>

                    <li>
                        <strong>Revisar las particiones:</strong>
                        Eliminar particiones antiguas con precaución.
                        <p>
                            Las particiones son divisiones lógicas de una
                            unidad de almacenamiento. Su eliminación puede
                            provocar la pérdida de información, por lo que
                            no debe realizarse sin identificar previamente
                            cada una.
                        </p>
                    </li>

                    <li>
                        <strong>Seleccionar el destino:</strong>
                        Seleccionar el espacio no asignado e iniciar la instalación.
                        <p>
                            Comprueba que el espacio seleccionado pertenece
                            al disco correcto. Después de confirmar la
                            selección, el asistente comenzará a copiar
                            los archivos necesarios.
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
                        de tus archivos antes de continuar. El proceso de
                        instalación <mark>borra</mark> los datos del disco
                        seleccionado.
                    </div>
                </div>

                <h3>Precauciones durante la instalación</h3>

                <ul>
                    <li>No elimines particiones sin identificar su contenido.</li>
                    <li>Comprueba dos veces la unidad de almacenamiento seleccionada.</li>
                    <li>No desconectes la computadora durante el procedimiento.</li>
                    <li>Evita retirar la memoria USB mientras el instalador la esté utilizando.</li>
                    <li>No interrumpas los reinicios automáticos del sistema.</li>
                    <li>Consulta la documentación oficial si aparece un error inesperado.</li>
                </ul>
            </section>

            <section>
                <h2>Elementos del instalador de Windows</h2>

                <article>
                    <h3>Configuración regional</h3>
                    <p>
                        Permite establecer el idioma de visualización,
                        la región y las preferencias de teclado.
                    </p>
                </article>

                <article>
                    <h3>Tipo de instalación</h3>
                    <p>
                        El asistente presenta diferentes alternativas
                        dependiendo de la versión y del contexto de
                        instalación. La instalación personalizada permite
                        seleccionar el destino del sistema operativo.
                    </p>
                </article>

                <article>
                    <h3>Administración de particiones</h3>
                    <p>
                        En esta pantalla se muestran las unidades y
                        particiones disponibles. Es fundamental distinguir
                        entre el disco de destino y otros dispositivos
                        de almacenamiento conectados.
                    </p>
                </article>

                <article>
                    <h3>Copia de archivos</h3>
                    <p>
                        Una vez confirmadas las opciones, Windows comienza
                        a copiar y preparar los archivos necesarios para
                        completar la instalación.
                    </p>
                </article>
            </section>

            <section>
                <h2>¿Qué son las particiones?</h2>

                <p>
                    Una partición es una división lógica de una unidad
                    de almacenamiento que permite organizar el espacio
                    disponible y administrar los datos.
                </p>

                <ul>
                    <li>
                        <strong>Partición del sistema:</strong>
                        contiene los archivos necesarios para iniciar
                        determinados componentes del sistema operativo.
                    </li>
                    <li>
                        <strong>Partición principal:</strong>
                        puede utilizarse para instalar Windows y almacenar
                        archivos del usuario.
                    </li>
                    <li>
                        <strong>Partición de recuperación:</strong>
                        puede contener herramientas y archivos utilizados
                        para recuperar el sistema.
                    </li>
                </ul>

                <aside>
                    <h3>Atención</h3>
                    <p>
                        No todas las particiones tienen la misma función.
                        Algunas son necesarias para el arranque o la
                        recuperación del sistema. Si no conoces su
                        propósito, evita eliminarlas.
                    </p>
                </aside>
            </section>

            <section>
                <h2>Recursos útiles</h2>

                <p>
                    Los siguientes enlaces permiten consultar información
                    adicional y regresar a cualquiera de las etapas
                    anteriores del procedimiento.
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
                        el proceso de instalación sin depender del disco
                        duro interno.
                    </p>
                </details>

                <details>
                    <summary>¿Cuánto tiempo tarda la instalación?</summary>
                    <p>
                        El tiempo puede variar dependiendo de la velocidad
                        de la unidad USB, el rendimiento de la computadora
                        y las características del almacenamiento.
                    </p>
                </details>

                <details>
                    <summary>¿Por qué la computadora se reinicia varias veces?</summary>
                    <p>
                        Durante la instalación, Windows puede reiniciar
                        automáticamente el equipo para completar diferentes
                        etapas de configuración.
                    </p>
                </details>

                <details>
                    <summary>¿Qué sucede si selecciono el disco equivocado?</summary>
                    <p>
                        Podrías instalar el sistema operativo en una unidad
                        diferente a la deseada o perder información.
                        Por eso es indispensable verificar el destino
                        antes de confirmar cualquier operación.
                    </p>
                </details>

                <details>
                    <summary>¿Qué hago si aparece un mensaje de error?</summary>
                    <p>
                        Anota el código o mensaje que aparece en pantalla.
                        Consulta la documentación oficial de Microsoft
                        para identificar la causa y encontrar una solución
                        adecuada.
                    </p>
                </details>

                <details>
                    <summary>¿Puedo retirar la memoria USB al terminar?</summary>
                    <p>
                        Cuando el instalador haya completado la instalación
                        y el equipo esté iniciando desde la unidad interna,
                        puedes retirar la memoria USB siguiendo las
                        indicaciones del asistente.
                    </p>
                </details>
            </section>

            <section>
                <h2>Comprobación del proceso</h2>

                <p>
                    Antes de continuar con el siguiente paso, comprueba
                    que la instalación haya avanzado correctamente.
                </p>

                <ul>
                    <li>El asistente reconoció la unidad de almacenamiento.</li>
                    <li>Se seleccionó correctamente el destino de instalación.</li>
                    <li>La copia de archivos terminó sin errores.</li>
                    <li>El equipo completó los reinicios correspondientes.</li>
                    <li>Windows muestra las opciones de configuración inicial cuando corresponde.</li>
                </ul>
            </section>

            <footer>
                <h2>Finalización del paso 3</h2>

                <p>
                    Una vez completada la instalación del sistema operativo,
                    será necesario realizar algunas configuraciones iniciales
                    y comprobar que los componentes de hardware funcionen
                    correctamente.
                </p>

                <p>
                    El siguiente paso consiste en instalar o actualizar
                    los controladores y comprobar si existen actualizaciones
                    disponibles para Windows.
                </p>

                <a href="/windows-paso4">
                    Continuar al paso 4: Drivers y actualizaciones
                </a>
            </footer>

        </div>
    </div>
</main>

@endsection
