
@extends('layouts.app')

@section('title', 'Software Útil para Reparación')
@section('meta_description', 'Herramientas y software para reparación de PCs')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Herramientas
        </div>
        <header>
            <h1>Software Útil para Reparación</h1>
            <p>Todo lo que necesitas para un taller básico de reparación</p>
        </header>
    </div>
</div>

<main>
    <div class="container">

        <section class="content-box">
            <header>
                <h2>Introducción a las herramientas de reparación</h2>
            </header>

            <p>
                La reparación y el mantenimiento de computadoras requieren
                herramientas adecuadas para realizar revisiones, identificar
                fallas y conservar los componentes en buenas condiciones.
            </p>

            <p>
                Un taller básico debe contar tanto con herramientas físicas
                como con programas especializados que permitan analizar
                el funcionamiento del hardware y del software.
            </p>

            <p>
                La selección correcta de estos recursos facilita el trabajo
                técnico y ayuda a evitar daños durante los procedimientos
                de mantenimiento.
            </p>
        </section>

        <section class="content-box">
            <h2>Herramientas físicas esenciales</h2>

            <p>
                Las herramientas físicas permiten realizar tareas de revisión,
                limpieza y mantenimiento de los componentes de una computadora.
            </p>

            <ul>
                <li>
                    Juego de destornilladores de precisión (Phillips, Torx, planos).
                    Se utilizan para trabajar con diferentes tipos de tornillos
                    presentes en computadoras y dispositivos.
                </li>
                <li>
                    Palancas de apertura / spudgers de plástico.
                    Ayudan a separar determinadas cubiertas sin utilizar
                    herramientas metálicas que puedan rayar las superficies.
                </li>
                <li>
                    Pinzas de punta fina.
                    Son útiles para manipular piezas pequeñas cuando el equipo
                    está apagado y desconectado.
                </li>
                <li>
                    Pulsera y tapete antiestático.
                    Ayudan a reducir el riesgo de descargas electrostáticas
                    que pueden afectar los componentes electrónicos.
                </li>
                <li>
                    Aire comprimido o sopladora eléctrica.
                    Se utilizan para retirar polvo de determinadas zonas
                    del equipo siguiendo las recomendaciones del fabricante.
                </li>
                <li>
                    Alcohol isopropílico (≥ 90 %).
                    Se utiliza en determinados procedimientos de limpieza
                    electrónica, siempre con el equipo desconectado y
                    permitiendo que se evapore completamente.
                </li>
                <li>
                    Pasta térmica de calidad.
                    Facilita la transferencia de calor entre el procesador
                    y la superficie del sistema de refrigeración.
                </li>
                <li>
                    Multímetro digital.
                    Permite realizar mediciones eléctricas cuando es utilizado
                    por una persona capacitada.
                </li>
                <li>
                    Lupa o lámpara con lupa.
                    Facilita la observación de conectores, componentes pequeños
                    y posibles daños visibles.
                </li>
            </ul>

            <h3>Organización de las herramientas</h3>

            <p>
                Mantener los instrumentos organizados permite localizarlos
                fácilmente y evita que se pierdan piezas pequeñas durante
                los procedimientos de mantenimiento.
            </p>

            <ol>
                <li>Clasifica las herramientas según su función.</li>
                <li>Guarda los destornilladores y accesorios en un estuche.</li>
                <li>Separa los materiales de limpieza de los instrumentos electrónicos.</li>
                <li>Comprueba que las herramientas estén limpias y en buen estado.</li>
                <li>Conserva los productos químicos en sus envases originales.</li>
            </ol>
        </section>

        <section class="content-box">
            <h2>Software recomendado</h2>

            <p>
                Los programas de diagnóstico permiten obtener información
                sobre los componentes, comprobar el estado de almacenamiento
                y detectar posibles problemas relacionados con el sistema.
            </p>

            <ul>
                <li>
                    <strong>Rufus</strong> — crear USB booteables de Windows y Linux.
                    Es una herramienta utilizada para preparar unidades USB
                    de instalación.
                </li>
                <li>
                    <strong>CrystalDiskInfo + CrystalDiskMark</strong> —
                    salud y velocidad del disco. El primero muestra información
                    sobre el estado de almacenamiento y el segundo permite
                    realizar pruebas de rendimiento.
                </li>
                <li>
                    <strong>HWMonitor / Open Hardware Monitor</strong> —
                    sensores. Permiten consultar información relacionada
                    con temperaturas, voltajes y otros valores del hardware.
                </li>
                <li>
                    <strong>CPU-Z / GPU-Z</strong> — información detallada
                    de componentes. Facilitan la identificación de características
                    del procesador y la tarjeta gráfica.
                </li>
                <li>
                    <strong>Malwarebytes</strong> — detección de malware.
                    Permite analizar el sistema en busca de software malicioso.
                </li>
                <li>
                    <strong>MemTest86</strong> — prueba de memoria RAM.
                    Ayuda a identificar posibles errores relacionados
                    con los módulos de memoria.
                </li>
            </ul>

            <h3>Clasificación del software por función</h3>

            <div>
                <article>
                    <h4>Diagnóstico de hardware</h4>
                    <p>
                        Programas que muestran información sobre los componentes
                        físicos y ayudan a identificar posibles fallas.
                    </p>
                    <ul>
                        <li>CPU-Z.</li>
                        <li>GPU-Z.</li>
                        <li>HWMonitor.</li>
                    </ul>
                </article>

                <article>
                    <h4>Almacenamiento</h4>
                    <p>
                        Herramientas que permiten consultar el estado de las
                        unidades y evaluar su rendimiento.
                    </p>
                    <ul>
                        <li>CrystalDiskInfo.</li>
                        <li>CrystalDiskMark.</li>
                    </ul>
                </article>

                <article>
                    <h4>Seguridad informática</h4>
                    <p>
                        Aplicaciones que ayudan a detectar amenazas y mantener
                        el sistema protegido.
                    </p>
                    <ul>
                        <li>Malwarebytes.</li>
                    </ul>
                </article>

                <article>
                    <h4>Instalación y memoria</h4>
                    <p>
                        Programas utilizados para preparar medios de instalación
                        y revisar el funcionamiento de la memoria RAM.
                    </p>
                    <ul>
                        <li>Rufus.</li>
                        <li>MemTest86.</li>
                    </ul>
                </article>
            </div>
        </section>

        <section class="content-box">
            <h2>Galería visual</h2>

            <p>
                A continuación se muestran algunos ejemplos de herramientas
                físicas utilizadas habitualmente en un taller de reparación
                de computadoras.
            </p>

            <div class="grid-2" style="margin-top:1rem;">
                <figure>
                    <img src="https://images.pexels.com/photos/4792511/pexels-photo-4792511.jpeg" alt="Destornilladores" width="300" height="390" style="border-radius:10px;width:100%;">
                    <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.3rem;">Set de destornilladores de precisión</figcaption>
                </figure>

                <figure>
                    <img src="https://images.pexels.com/photos/10558600/pexels-photo-10558600.jpeg" alt="Pasta térmica" width="300" height="390" style="border-radius:10px;width:100%;">
                    <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.3rem;">Tubo de pasta térmica de calidad</figcaption>
                </figure>
            </div>

            <p>
                Las herramientas ilustradas representan algunos de los
                materiales básicos que pueden encontrarse en un espacio
                dedicado al mantenimiento de computadoras.
            </p>
        </section>

        <section class="content-box">
            <h2>Características de un taller básico</h2>

            <p>
                Un espacio de trabajo adecuado debe permitir realizar
                revisiones y procedimientos de mantenimiento de manera
                ordenada y segura.
            </p>

            <h3>Elementos importantes</h3>

            <ul>
                <li>Una mesa de trabajo limpia y estable.</li>
                <li>Iluminación suficiente para observar los componentes.</li>
                <li>Espacio para organizar herramientas y piezas.</li>
                <li>Superficie y accesorios de protección antiestática.</li>
                <li>Acceso a una computadora para ejecutar herramientas de diagnóstico.</li>
                <li>Recipientes para almacenar tornillos y piezas pequeñas.</li>
            </ul>

            <aside>
                <h3>Importancia del orden</h3>
                <p>
                    Un área de trabajo organizada facilita la identificación
                    de cada componente y ayuda a reducir errores durante
                    las tareas de mantenimiento.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <h2>Recomendaciones de seguridad</h2>

            <p>
                Antes de realizar cualquier procedimiento, es importante
                considerar las medidas de seguridad necesarias para proteger
                tanto al técnico como al equipo.
            </p>

            <ol>
                <li>Apaga la computadora antes de realizar tareas físicas.</li>
                <li>Desconecta los cables de alimentación y los accesorios externos.</li>
                <li>Utiliza protección contra descargas electrostáticas.</li>
                <li>Evita trabajar con líquidos cerca de los componentes electrónicos.</li>
                <li>Utiliza herramientas adecuadas para cada procedimiento.</li>
                <li>Consulta las recomendaciones del fabricante.</li>
                <li>Evita manipular fuentes de poder o circuitos eléctricos internos.</li>
            </ol>

            <aside>
                <h3>Uso responsable de herramientas</h3>
                <p>
                    Algunas herramientas requieren conocimientos técnicos
                    para utilizarse correctamente. Los trabajos que impliquen
                    mediciones eléctricas o desmontaje de componentes delicados
                    deben quedar a cargo de una persona capacitada.
                </p>
            </aside>
        </section>

        <section class="content-box">
            <h2>Mantenimiento de las herramientas</h2>

            <p>
                Las herramientas también necesitan cuidados para conservar
                su utilidad y prolongar su vida útil.
            </p>

            <ul>
                <li>Limpia los instrumentos después de utilizarlos.</li>
                <li>Guarda cada herramienta en el lugar correspondiente.</li>
                <li>Revisa periódicamente el estado de los cables y accesorios.</li>
                <li>Evita golpes y caídas que puedan dañar los instrumentos.</li>
                <li>Comprueba las fechas y condiciones de almacenamiento de los productos.</li>
            </ul>

            <p>
                La conservación adecuada de los materiales permite mantener
                un espacio de trabajo funcional y preparado para futuras
                tareas de diagnóstico y reparación.
            </p>
        </section>

        <section class="content-box">
            <header>
                <h2>Conclusión</h2>
            </header>

            <p>
                Contar con herramientas físicas y programas especializados
                es fundamental para realizar trabajos básicos de diagnóstico
                y mantenimiento de computadoras.
            </p>

            <p>
                La combinación de instrumentos adecuados, software confiable
                y buenas prácticas de seguridad permite trabajar de manera
                más organizada y obtener información útil sobre el estado
                de los equipos.
            </p>

            <footer>
                <p class="text-muted">
                    Recuerda que utilizar las herramientas correctas y seguir
                    las recomendaciones de seguridad es esencial en cualquier
                    taller de reparación.
                </p>
            </footer>
        </section>

    </div>
</main>

@endsection
