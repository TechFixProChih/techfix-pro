
@extends('layouts.app')

@section('title', 'Limpieza de Disco y Optimización')
@section('meta_description', 'Guía de mantenimiento preventivo de computadoras')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/mantenimiento">Mantenimiento</a> /
            Limpieza de Disco y Optimización
        </div>

        <h1>Limpieza de Disco y Optimización</h1>
        <p>Extiende la vida útil de tu equipo con estas prácticas</p>

        <p>
            Aprende a liberar espacio de almacenamiento, organizar
            tus archivos y mantener Windows funcionando correctamente.
        </p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section class="maintenance-introduction">
                <h2>¿Por qué es importante?</h2>

                <p>
                    El mantenimiento preventivo evita fallas graves,
                    mejora el rendimiento y puede ahorrarte el costo
                    de un equipo nuevo. Una limpieza y revisión cada
                    6 meses marca una gran diferencia.
                </p>

                <p>
                    Con el uso diario, una computadora puede acumular
                    archivos temporales, programas innecesarios
                    y datos que ocupan espacio en las unidades
                    de almacenamiento.
                </p>

                <article>
                    <h3>Beneficios de la optimización</h3>
                    <ul>
                        <li>Mejor organización de los archivos.</li>
                        <li>Mayor disponibilidad de espacio.</li>
                        <li>Identificación de programas innecesarios.</li>
                        <li>Mejor control del estado del almacenamiento.</li>
                        <li>Conservación general del sistema.</li>
                    </ul>
                </article>
            </section>

            <figure style="margin:1.2rem 0;">
                <img
                    src="https://images.pexels.com/photos/10558599/pexels-photo-10558599.jpeg"
                    alt="Limpieza de PC"
                    width="600"
                    height="240"
                    style="border-radius:10px;width:100%;height:auto;">

                <figcaption class="text-muted"
                    style="font-size:0.85rem;margin-top:0.4rem;">
                    Limpieza interna de un equipo de escritorio
                </figcaption>
            </figure>

            <section class="disk-cleaning">
                <h2>Limpieza de disco</h2>

                <p>
                    La limpieza de disco consiste en identificar
                    y eliminar archivos que ya no son necesarios
                    para recuperar espacio de almacenamiento.
                </p>

                <h3>Elementos que pueden ocupar espacio</h3>

                <ul>
                    <li>Archivos temporales del sistema.</li>
                    <li>Archivos de la papelera de reciclaje.</li>
                    <li>Archivos temporales de aplicaciones.</li>
                    <li>Descargas que ya no se necesitan.</li>
                    <li>Instaladores antiguos.</li>
                </ul>

                <aside>
                    <h3>Precaución</h3>
                    <p>
                        Antes de eliminar archivos, revisa su contenido.
                        No borres documentos personales ni archivos
                        del sistema cuya función desconozcas.
                    </p>
                </aside>
            </section>

            <section class="windows-optimization">
                <h2>Optimización de Windows</h2>

                <p>
                    Además de liberar espacio, existen diferentes
                    prácticas que ayudan a mantener organizado
                    el sistema operativo.
                </p>

                <article>
                    <h3>Administrar programas instalados</h3>
                    <p>
                        Revisa periódicamente las aplicaciones
                        instaladas y desinstala aquellas que ya no
                        utilizas, siempre que no sean necesarias
                        para el funcionamiento del equipo.
                    </p>
                </article>

                <article>
                    <h3>Controlar aplicaciones de inicio</h3>
                    <p>
                        Algunos programas se ejecutan automáticamente
                        cuando inicia Windows. Revisar esta lista
                        permite identificar aplicaciones que no
                        necesitan iniciarse con el sistema.
                    </p>
                </article>

                <article>
                    <h3>Actualizar Windows</h3>
                    <p>
                        Las actualizaciones pueden incluir mejoras
                        de seguridad, correcciones de errores
                        y mejoras de compatibilidad.
                    </p>
                </article>
            </section>

            <section class="storage-types">
                <h2>Tipos de almacenamiento</h2>

                <p>
                    El tipo de unidad instalada también influye
                    en el comportamiento y rendimiento general
                    de una computadora.
                </p>

                <dl>
                    <dt><strong>HDD (disco duro mecánico)</strong></dt>
                    <dd>
                        Utiliza componentes mecánicos para almacenar
                        y leer información. Generalmente ofrece
                        grandes capacidades de almacenamiento.
                    </dd>

                    <dt><strong>SSD SATA</strong></dt>
                    <dd>
                        Utiliza memoria flash y ofrece velocidades
                        superiores a las de un HDD convencional.
                    </dd>

                    <dt><strong>SSD NVMe</strong></dt>
                    <dd>
                        Utiliza la interfaz PCIe y puede alcanzar
                        velocidades de transferencia muy elevadas,
                        dependiendo del modelo y del equipo.
                    </dd>
                </dl>
            </section>

            <section class="maintenance-calendar">
                <h2>Calendario recomendado</h2>

                <p>
                    La siguiente tabla presenta una referencia
                    de las tareas de mantenimiento y la frecuencia
                    con la que pueden realizarse.
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tarea</th>
                                <th>Frecuencia</th>
                                <th>Dificultad</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Limpieza de polvo interno</td>
                                <td>Cada 3–6 meses</td>
                                <td>
                                    <span class="badge badge-orange">Media</span>
                                </td>
                            </tr>

                            <tr>
                                <td>Actualizaciones de Windows</td>
                                <td>Semanal</td>
                                <td>
                                    <span class="badge badge-green">Fácil</span>
                                </td>
                            </tr>

                            <tr>
                                <td>Limpieza de disco / archivos temporales</td>
                                <td>Mensual</td>
                                <td>
                                    <span class="badge badge-green">Fácil</span>
                                </td>
                            </tr>

                            <tr>
                                <td>Cambio de pasta térmica</td>
                                <td>Cada 2–3 años</td>
                                <td>
                                    <span class="badge badge-orange">Alta</span>
                                </td>
                            </tr>

                            <tr>
                                <td>Revisión de temperaturas</td>
                                <td>Mensual</td>
                                <td>
                                    <span class="badge badge-green">Fácil</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <aside>
                    <h3>Nota sobre las frecuencias</h3>
                    <p>
                        Estos periodos son orientativos. La frecuencia
                        real depende del ambiente, el uso de la computadora,
                        sus componentes y las recomendaciones del fabricante.
                    </p>
                </aside>
            </section>

            <section class="disk-recommendations">
                <h2>Buenas prácticas de almacenamiento</h2>

                <ol>
                    <li>
                        Organiza tus documentos en carpetas
                        para encontrarlos fácilmente.
                    </li>
                    <li>
                        Evita instalar programas que no necesitas.
                    </li>
                    <li>
                        Revisa periódicamente el espacio disponible.
                    </li>
                    <li>
                        Realiza copias de seguridad de tus archivos importantes.
                    </li>
                    <li>
                        Comprueba el estado de salud de tus unidades.
                    </li>
                </ol>
            </section>

            <section class="related-links">
                <h2>Enlaces relacionados</h2>

                <p>
                    Consulta otras guías para complementar
                    el mantenimiento de tu computadora.
                </p>

                <ul>
                    <li>
                        <a href="/limpieza-hardware">
                            Limpieza de hardware
                        </a>
                    </li>
                    <li>
                        <a href="/actualizaciones">
                            Actualizaciones de software
                        </a>
                    </li>
                    <li>
                        <a href="/limpieza-disco">
                            Limpieza de disco
                        </a>
                    </li>
                    <li>
                        <a href="/pasta-termica">
                            Cambio de pasta térmica
                        </a>
                    </li>
                </ul>
            </section>

            <section class="maintenance-conclusion">
                <h2>Conclusión</h2>

                <p>
                    La limpieza de disco y la optimización de Windows
                    son actividades importantes para conservar
                    el almacenamiento organizado y mantener
                    un funcionamiento adecuado.
                </p>

                <p>
                    Combinar estas prácticas con revisiones periódicas,
                    actualizaciones y copias de seguridad ayuda
                    a proteger la información y prolongar
                    la vida útil del equipo.
                </p>
            </section>

            <footer>
                <p>
                    El mantenimiento preventivo es una parte fundamental
                    del cuidado de cualquier computadora.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
