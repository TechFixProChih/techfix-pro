@extends('layouts.app')

@section('title', 'Galería de Herramientas')
@section('meta_description', 'Herramientas y software para reparación de PCs')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / <span>Herramientas</span>
        </div>

        <header>
            <h1>Galería de Herramientas</h1>
            <p>Todo lo que necesitas para un taller básico de reparación</p>
            <p>Conoce los instrumentos y programas utilizados en el mantenimiento informático.</p>
        </header>
    </div>
</div>

<main>
<div class="container">

    <article class="content-box">

        <section>
            <h2>Introducción a las herramientas de reparación</h2>
            <p>
                El mantenimiento de computadoras requiere diferentes
                herramientas que permiten realizar revisiones,
                instalaciones y reparaciones de manera organizada.
            </p>

            <p>
                Un taller de soporte técnico debe contar con instrumentos
                adecuados para trabajar con componentes electrónicos
                y realizar diagnósticos de hardware y software.
            </p>

            <div class="tool-information">
                <h3>Importancia de contar con herramientas adecuadas</h3>
                <p>
                    Utilizar herramientas apropiadas ayuda a reducir
                    el riesgo de daños físicos y facilita las tareas
                    de mantenimiento preventivo y correctivo.
                </p>
            </div>
        </section>

        <section>
            <h2>Herramientas físicas esenciales</h2>

            <p>
                Estos instrumentos son utilizados para realizar
                diferentes procedimientos de mantenimiento
                en computadoras de escritorio y laptops.
            </p>

            <ul>
                <li>Juego de destornilladores de precisión (Phillips, Torx, planos)</li>
                <li>Palancas de apertura / spudgers de plástico</li>
                <li>Pinzas de punta fina</li>
                <li>Pulsera y tapete antiestático</li>
                <li>Aire comprimido o sopladora eléctrica</li>
                <li>Alcohol isopropílico (≥ 90 %)</li>
                <li>Pasta térmica de calidad</li>
                <li>Multímetro digital</li>
                <li>Lupa o lámpara con lupa</li>
            </ul>

            <div class="additional-information">
                <h3>Funciones de las herramientas</h3>

                <div>
                    <h4>Herramientas de precisión</h4>
                    <p>
                        Permiten trabajar con tornillos pequeños
                        y componentes que requieren cuidado.
                    </p>
                </div>

                <div>
                    <h4>Herramientas antiestáticas</h4>
                    <p>
                        Ayudan a reducir los riesgos relacionados
                        con las descargas electrostáticas.
                    </p>
                </div>

                <div>
                    <h4>Herramientas de limpieza</h4>
                    <p>
                        Facilitan la eliminación de polvo y residuos
                        acumulados en diferentes partes del equipo.
                    </p>
                </div>
            </div>
        </section>

        <section>
            <h2>Software recomendado</h2>

            <p>
                Además de las herramientas físicas, existen programas
                especializados que permiten consultar información
                del sistema y comprobar el estado de los componentes.
            </p>

            <ul>
                <li>
                    <strong>Rufus</strong> — crear USB booteables de Windows y Linux.
                    <p>Permite preparar unidades USB de instalación.</p>
                </li>

                <li>
                    <strong>CrystalDiskInfo + CrystalDiskMark</strong> — salud y velocidad del disco.
                    <p>Ayudan a consultar el estado y rendimiento del almacenamiento.</p>
                </li>

                <li>
                    <strong>HWMonitor / Open Hardware Monitor</strong> — sensores.
                    <p>Permiten consultar temperaturas y otros valores del hardware.</p>
                </li>

                <li>
                    <strong>CPU-Z / GPU-Z</strong> — información detallada de componentes.
                    <p>Proporcionan información sobre procesadores y tarjetas gráficas.</p>
                </li>

                <li>
                    <strong>Malwarebytes</strong> — detección de malware.
                    <p>Ayuda a identificar y eliminar diferentes amenazas informáticas.</p>
                </li>

                <li>
                    <strong>MemTest86</strong> — prueba de memoria RAM.
                    <p>Permite comprobar si existen errores relacionados con la memoria.</p>
                </li>
            </ul>
        </section>

        <section>
            <h2>Galería visual</h2>

            <p>
                A continuación se muestran algunos ejemplos de herramientas
                utilizadas durante los trabajos de reparación y mantenimiento.
            </p>

            <div class="grid-2" style="margin-top:1rem;">

                <figure>
                    <img src="https://images.pexels.com/photos/4792511/pexels-photo-4792511.jpeg" alt="Destornilladores" width="320" height="450" style="border-radius:10px;width:100%;">
                    <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.3rem;">
                        Set de destornilladores de precisión
                    </figcaption>
                    <p>
                        Herramientas utilizadas para retirar y colocar
                        tornillos en diferentes componentes.
                    </p>
                </figure>

                <figure>
                    <img src="https://images.pexels.com/photos/10558600/pexels-photo-10558600.jpeg" alt="Pasta térmica" width="320" height="450" style="border-radius:10px;width:100%;">
                    <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.3rem;">
                        Tubo de pasta térmica de calidad
                    </figcaption>
                    <p>
                        Material utilizado para mejorar la transferencia
                        de calor entre el procesador y el disipador.
                    </p>
                </figure>

            </div>
        </section>

        <section>
            <h2>Organización de un taller técnico</h2>

            <p>
                Mantener un espacio de trabajo ordenado facilita
                las actividades de reparación y permite localizar
                rápidamente los instrumentos necesarios.
            </p>

            <div>
                <h3>Almacenamiento de herramientas</h3>
                <p>
                    Utiliza cajas, organizadores y compartimentos
                    para clasificar los diferentes instrumentos.
                </p>
            </div>

            <div>
                <h3>Área de trabajo</h3>
                <p>
                    Mantén una superficie limpia, iluminada y adecuada
                    para realizar tareas de mantenimiento.
                </p>
            </div>

            <div>
                <h3>Control de materiales</h3>
                <p>
                    Revisa periódicamente el estado de las herramientas
                    y reemplaza aquellas que presenten daños.
                </p>
            </div>
        </section>

        <section>
            <h2>Recomendaciones de seguridad</h2>

            <ul>
                <li>Desconecta los equipos antes de realizar mantenimiento.</li>
                <li>Utiliza protección contra descargas electrostáticas.</li>
                <li>No utilices herramientas dañadas.</li>
                <li>Mantén los líquidos alejados de los componentes electrónicos.</li>
                <li>Consulta los manuales de servicio de los fabricantes.</li>
                <li>Guarda correctamente los materiales después de utilizarlos.</li>
            </ul>
        </section>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ</span>
            <div>
                <strong>Recomendación:</strong>
                <p>
                    Selecciona las herramientas de acuerdo con el tipo
                    de reparación que vas a realizar. Utilizar instrumentos
                    adecuados ayuda a proteger los componentes electrónicos
                    y facilita el trabajo técnico.
                </p>
            </div>
        </aside>

        <footer class="content-footer">
            <p>TechFix Pro - Galería de herramientas y software.</p>
            <p>Equipamiento básico para mantenimiento y reparación de computadoras.</p>
        </footer>

    </article>

</div>
</main>

@endsection
