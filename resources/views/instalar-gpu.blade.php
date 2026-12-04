
@extends('layouts.app')

@section('title', 'Instalar Tarjeta Gráfica')
@section('meta_description', 'Guía profesional: Instalar Tarjeta Gráfica')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Hardware / Instalar Tarjeta Gráfica
        </div>

        <h1>Instalar Tarjeta Gráfica</h1>
        <p>Procedimiento seguro para realizar este upgrade o reparación</p>

        <p>
            Aprende sobre los componentes gráficos, su compatibilidad
            y las consideraciones necesarias antes de realizar
            una actualización de hardware.
        </p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section class="gpu-introduction">
                <h2>¿Qué es una tarjeta gráfica?</h2>

                <p>
                    La tarjeta gráfica, también conocida como GPU,
                    es un componente encargado de procesar y generar
                    las imágenes que aparecen en el monitor.
                </p>

                <p>
                    Es especialmente importante para videojuegos,
                    edición de video, modelado tridimensional
                    y aplicaciones que requieren procesamiento gráfico.
                </p>

                <aside>
                    <h3>Tipos de tarjetas gráficas</h3>
                    <ul>
                        <li>
                            <strong>Integradas:</strong>
                            incorporadas en el procesador o sistema.
                        </li>
                        <li>
                            <strong>Discretas:</strong>
                            componentes independientes que pueden
                            instalarse en equipos compatibles.
                        </li>
                    </ul>
                </aside>
            </section>

            <section class="gpu-safety">
                <h2>Precauciones de seguridad</h2>

                <p>
                    Antes de realizar cualquier intervención,
                    es necesario preparar el área de trabajo
                    y comprobar que el equipo esté completamente apagado.
                </p>

                <ul>
                    <li>
                        Desconecta completamente la alimentación y,
                        si es laptop, retira la batería cuando el
                        procedimiento del fabricante lo permita.
                    </li>
                    <li>
                        Usa una pulsera antiestática siempre que sea posible.
                    </li>
                    <li>
                        Trabaja sobre una superficie limpia, seca
                        y no conductora.
                    </li>
                    <li>
                        Organiza y etiqueta los tornillos para
                        no perderlos ni confundirlos.
                    </li>
                    <li>
                        Toma fotos durante el desarmado para recordar
                        el orden de montaje.
                    </li>
                </ul>

                <article>
                    <h3>Protección de los componentes</h3>
                    <p>
                        Los componentes electrónicos pueden ser sensibles
                        a las descargas electrostáticas. Por ello,
                        es importante manipularlos cuidadosamente
                        y seguir las recomendaciones del fabricante.
                    </p>
                </article>
            </section>

            <section class="gpu-compatibility">
                <h2>Comprobar compatibilidad</h2>

                <p>
                    Antes de adquirir una tarjeta gráfica,
                    es importante verificar que sea compatible
                    con el resto de los componentes del equipo.
                </p>

                <ul>
                    <li>
                        <strong>Placa base:</strong>
                        comprobar las conexiones y compatibilidad
                        de la interfaz.
                    </li>
                    <li>
                        <strong>Fuente de alimentación:</strong>
                        revisar la potencia recomendada y los
                        conectores disponibles.
                    </li>
                    <li>
                        <strong>Gabinete:</strong>
                        verificar el espacio físico disponible
                        para la tarjeta.
                    </li>
                    <li>
                        <strong>Procesador:</strong>
                        considerar el equilibrio general del sistema.
                    </li>
                    <li>
                        <strong>Monitor:</strong>
                        comprobar las salidas de video compatibles.
                    </li>
                </ul>

                <aside>
                    <h3>Importante</h3>
                    <p>
                        Algunas laptops tienen gráficos integrados
                        o tarjetas soldadas a la placa base.
                        En esos casos, no es posible realizar
                        una sustitución convencional.
                    </p>
                </aside>
            </section>

            <section class="gpu-steps">
                <h2>Pasos principales</h2>

                <p>
                    Los siguientes puntos describen las etapas generales
                    que deben considerarse en una actualización.
                    El procedimiento exacto depende del modelo del equipo.
                </p>

                <ol class="steps">
                    <li>
                        Identifica el componente exacto y verifica
                        compatibilidad (modelo, velocidad y factor de forma).
                    </li>
                    <li>
                        Consulta el manual de servicio de tu equipo,
                        especialmente en laptops.
                    </li>
                    <li>
                        Retira el componente antiguo con cuidado,
                        sin forzar conectores.
                    </li>
                    <li>
                        Inserta el nuevo componente asegurando
                        la orientación correcta (muescas, llaves, etc.).
                    </li>
                    <li>
                        Fija correctamente, vuelve a conectar cables
                        y cierra el equipo.
                    </li>
                    <li>
                        Enciende y verifica el reconocimiento
                        del componente en el sistema.
                    </li>
                </ol>
            </section>

            <section class="gpu-tools">
                <h2>Herramientas recomendadas</h2>

                <p>
                    Para las tareas de revisión y mantenimiento
                    se pueden utilizar los siguientes instrumentos:
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Herramienta</th>
                                <th>Uso principal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>Destornillador Phillips #0 y #00</td>
                                <td>Tornillos pequeños de laptops y placas</td>
                            </tr>
                            <tr>
                                <td>Palancas de plástico (spudgers)</td>
                                <td>Abrir carcasas sin rayar ni romper clips</td>
                            </tr>
                            <tr>
                                <td>Pulsera y tapete antiestático</td>
                                <td>Proteger componentes sensibles a ESD</td>
                            </tr>
                            <tr>
                                <td>Pinzas de punta fina</td>
                                <td>Conectores y cables planos difíciles</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="gpu-verification">
                <h2>Comprobaciones posteriores</h2>

                <p>
                    Una vez que el equipo haya sido cerrado y encendido,
                    se debe comprobar que la tarjeta gráfica funcione
                    correctamente.
                </p>

                <ul>
                    <li>Verificar que el sistema reconozca la GPU.</li>
                    <li>Comprobar que los controladores estén instalados.</li>
                    <li>Revisar que la imagen se muestre correctamente.</li>
                    <li>Consultar las temperaturas de funcionamiento.</li>
                    <li>Comprobar que no existan errores en el sistema.</li>
                </ul>

                <article>
                    <h3>Controladores gráficos</h3>
                    <p>
                        Los controladores permiten que el sistema operativo
                        se comunique correctamente con la tarjeta gráfica.
                        Se recomienda utilizar las versiones oficiales
                        proporcionadas por el fabricante.
                    </p>
                </article>
            </section>

            <section class="gpu-problems">
                <h2>Problemas frecuentes</h2>

                <dl>
                    <dt><strong>El sistema no reconoce la tarjeta</strong></dt>
                    <dd>
                        Puede existir un problema de compatibilidad,
                        conexión o configuración.
                    </dd>

                    <dt><strong>No aparece imagen en el monitor</strong></dt>
                    <dd>
                        Es necesario comprobar las conexiones de video
                        y la configuración de salida.
                    </dd>

                    <dt><strong>Temperaturas elevadas</strong></dt>
                    <dd>
                        Se recomienda revisar la ventilación,
                        el flujo de aire y el estado del sistema
                        de refrigeración.
                    </dd>

                    <dt><strong>Controladores con errores</strong></dt>
                    <dd>
                        Puede ser necesario revisar la versión
                        del controlador instalado.
                    </dd>
                </dl>
            </section>

            <section class="gpu-recommendations">
                <h2>Recomendaciones finales</h2>

                <ul>
                    <li>Consulta siempre la documentación del fabricante.</li>
                    <li>Comprueba las dimensiones antes de comprar una GPU.</li>
                    <li>No fuerces conectores ni componentes.</li>
                    <li>Verifica la capacidad de la fuente de alimentación.</li>
                    <li>Realiza pruebas después de cualquier actualización.</li>
                </ul>

                <div class="alert alert-info">
                    <span class="alert-icon">ℹ️</span>
                    <div>
                        Si no te sientes seguro realizando esta operación,
                        es preferible llevar el equipo a un técnico calificado.
                        Algunas intervenciones pueden anular la garantía
                        del fabricante.
                    </div>
                </div>
            </section>

            <footer class="gpu-conclusion">
                <h2>Conclusión</h2>

                <p>
                    La tarjeta gráfica es un componente fundamental
                    para el procesamiento visual de una computadora.
                    Elegir un modelo compatible y realizar una revisión
                    adecuada permite mejorar las capacidades gráficas
                    del equipo.
                </p>

                <p>
                    La seguridad, la compatibilidad y las pruebas
                    posteriores son aspectos esenciales en cualquier
                    actualización de hardware.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
