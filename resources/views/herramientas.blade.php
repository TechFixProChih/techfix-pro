
@extends('layouts.app')

@section('title', 'Lista Completa de Herramientas')
@section('meta_description', 'Herramientas y software para reparación de PCs')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Herramientas
        </div>

        <h1>Lista Completa de Herramientas</h1>
        <p>Todo lo que necesitas para un taller básico de reparación</p>

        <p>
            Conoce los instrumentos físicos y programas informáticos
            que facilitan el diagnóstico, mantenimiento y reparación
            de computadoras.
        </p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section class="physical-tools">
                <header>
                    <h2>Herramientas físicas esenciales</h2>
                    <p>
                        Estas herramientas permiten realizar trabajos
                        de mantenimiento y revisión de los componentes
                        internos y externos de una computadora.
                    </p>
                </header>

                <ul>
                    <li>
                        <strong>Juego de destornilladores de precisión:</strong>
                        Phillips, Torx y planos para diferentes tipos
                        de tornillos.
                    </li>
                    <li>
                        <strong>Palancas de apertura:</strong>
                        herramientas de plástico para separar cubiertas
                        sin dañar fácilmente las superficies.
                    </li>
                    <li>
                        <strong>Pinzas de punta fina:</strong>
                        útiles para manipular piezas pequeñas.
                    </li>
                    <li>
                        <strong>Pulsera y tapete antiestático:</strong>
                        ayudan a reducir el riesgo de descargas
                        electrostáticas.
                    </li>
                    <li>
                        <strong>Aire comprimido o sopladora eléctrica:</strong>
                        utilizados para retirar polvo de determinadas zonas.
                    </li>
                    <li>
                        <strong>Alcohol isopropílico (≥ 90 %):</strong>
                        utilizado para la limpieza de componentes
                        electrónicos cuando corresponde.
                    </li>
                    <li>
                        <strong>Pasta térmica de calidad:</strong>
                        mejora la transferencia de calor entre el
                        procesador y el disipador.
                    </li>
                    <li>
                        <strong>Multímetro digital:</strong>
                        permite realizar mediciones eléctricas básicas.
                    </li>
                    <li>
                        <strong>Lupa o lámpara con lupa:</strong>
                        facilita la inspección de piezas pequeñas.
                    </li>
                </ul>

                <aside>
                    <h3>Importancia de las herramientas adecuadas</h3>
                    <p>
                        Utilizar instrumentos apropiados ayuda a prevenir
                        daños accidentales y facilita el trabajo durante
                        los procedimientos de mantenimiento.
                    </p>
                </aside>
            </section>

            <section class="software-tools">
                <header>
                    <h2>Software recomendado</h2>
                    <p>
                        Los siguientes programas permiten obtener
                        información del sistema, comprobar componentes
                        y realizar diferentes tareas de diagnóstico.
                    </p>
                </header>

                <ul>
                    <li>
                        <strong>Rufus</strong> — crear USB booteables
                        de Windows y Linux.
                    </li>
                    <li>
                        <strong>CrystalDiskInfo + CrystalDiskMark</strong>
                        — salud y velocidad del disco.
                    </li>
                    <li>
                        <strong>HWMonitor / Open Hardware Monitor</strong>
                        — sensores y temperaturas.
                    </li>
                    <li>
                        <strong>CPU-Z / GPU-Z</strong> — información
                        detallada de componentes.
                    </li>
                    <li>
                        <strong>Malwarebytes</strong> — detección de malware.
                    </li>
                    <li>
                        <strong>MemTest86</strong> — prueba de memoria RAM.
                    </li>
                </ul>

                <article>
                    <h3>Diagnóstico mediante programas</h3>
                    <p>
                        Las aplicaciones de diagnóstico permiten consultar
                        características del hardware y detectar posibles
                        problemas de funcionamiento.
                    </p>
                    <p>
                        Es recomendable utilizar versiones oficiales
                        y mantener los programas actualizados para
                        obtener resultados confiables.
                    </p>
                </article>
            </section>

            <section class="tool-gallery">
                <h2>Galería visual</h2>
                <p>
                    Algunos ejemplos de herramientas utilizadas
                    habitualmente en un taller de reparación.
                </p>

                <div class="grid-2" style="margin-top:1rem;">

                    <figure>
                        <img
                            src="https://images.pexels.com/photos/5583106/pexels-photo-5583106.jpeg"
                            alt="Destornilladores"
                            width="320"
                            height="390"
                            style="border-radius:10px;width:100%;">

                        <figcaption class="text-muted"
                            style="font-size:0.85rem;margin-top:0.3rem;">
                            Set de destornilladores de precisión
                        </figcaption>

                        <p>
                            Permiten trabajar con diferentes tipos
                            de tornillos presentes en computadoras.
                        </p>
                    </figure>

                    <figure>
                        <img
                            src="https://images.pexels.com/photos/34353878/pexels-photo-34353878.jpeg"
                            alt="Pasta térmica"
                            width="320"
                            height="390"
                            style="border-radius:10px;width:100%;">

                        <figcaption class="text-muted"
                            style="font-size:0.85rem;margin-top:0.3rem;">
                            Tubo de pasta térmica de calidad
                        </figcaption>

                        <p>
                            Se utiliza durante el mantenimiento
                            del sistema de refrigeración del procesador.
                        </p>
                    </figure>

                </div>
            </section>

            <section class="tool-organization">
                <h2>Organización del taller</h2>

                <p>
                    Mantener las herramientas organizadas permite
                    trabajar de manera más eficiente y encontrar
                    rápidamente los instrumentos necesarios.
                </p>

                <ol>
                    <li>Separar las herramientas físicas del software.</li>
                    <li>Guardar los tornillos y piezas pequeñas en recipientes.</li>
                    <li>Conservar los instrumentos de medición protegidos.</li>
                    <li>Mantener respaldos de los programas importantes.</li>
                    <li>Revisar periódicamente el estado de las herramientas.</li>
                </ol>

                <article>
                    <h3>Espacio de trabajo</h3>
                    <p>
                        Una superficie limpia, ordenada y bien iluminada
                        facilita las tareas de mantenimiento y reduce
                        los errores durante una reparación.
                    </p>
                </article>
            </section>

            <section class="tool-safety">
                <h2>Recomendaciones de seguridad</h2>

                <p>
                    Antes de realizar cualquier procedimiento,
                    es importante revisar las condiciones del equipo
                    y seguir las medidas de seguridad correspondientes.
                </p>

                <ul>
                    <li>Desconectar el equipo de la corriente antes de intervenirlo.</li>
                    <li>Utilizar protección antiestática adecuada.</li>
                    <li>Evitar trabajar sobre superficies húmedas.</li>
                    <li>Manipular los componentes con cuidado.</li>
                    <li>Consultar las indicaciones del fabricante.</li>
                </ul>

                <aside>
                    <h3>Consejo para principiantes</h3>
                    <p>
                        No es necesario adquirir todas las herramientas
                        desde el primer día. Un conjunto básico y de buena
                        calidad permite comenzar con tareas sencillas
                        de mantenimiento.
                    </p>
                </aside>
            </section>

            <footer>
                <h2>Conclusión</h2>
                <p>
                    Contar con herramientas adecuadas y programas
                    de diagnóstico facilita el mantenimiento de
                    computadoras y permite realizar revisiones
                    de manera más organizada.
                </p>
                <p>
                    La preparación, la seguridad y el conocimiento
                    de cada instrumento son elementos importantes
                    para obtener buenos resultados en un taller técnico.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
