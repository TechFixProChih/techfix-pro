
@extends('layouts.app')

@section('title', 'Fuente de Poder (PSU)')
@section('meta_description', 'Guía profesional: Fuente de Poder (PSU)')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="#">Hardware</a> /
            <span>Fuente de Poder (PSU)</span>
        </div>

        <header>
            <h1>Fuente de Poder (PSU)</h1>
            <p>Procedimiento seguro para realizar este upgrade o reparación</p>
            <p>Información sobre alimentación eléctrica y mantenimiento de hardware.</p>
        </header>
    </div>
</div>

<main>
<div class="container">

    <article class="content-box">

        <section>
            <h2>¿Qué es una fuente de poder?</h2>
            <p>
                La fuente de poder, también conocida como PSU,
                es un componente encargado de convertir la energía
                eléctrica de la toma de corriente en los voltajes
                necesarios para alimentar los componentes internos
                de una computadora.
            </p>

            <p>
                Su correcto funcionamiento es fundamental para
                proporcionar energía estable al procesador,
                tarjeta gráfica, placa madre y unidades de almacenamiento.
            </p>

            <div class="component-information">
                <h3>Funciones principales</h3>
                <ul>
                    <li>Distribuir energía a los componentes.</li>
                    <li>Convertir la corriente eléctrica.</li>
                    <li>Proteger el equipo mediante circuitos de seguridad.</li>
                    <li>Proporcionar diferentes niveles de voltaje.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>Precauciones de seguridad</h2>
            <p>
                Antes de realizar cualquier mantenimiento relacionado
                con la fuente de poder, es importante tomar precauciones
                para evitar accidentes y daños en el equipo.
            </p>

            <ul>
                <li>Desconecta completamente la alimentación y, si es laptop, retira la batería</li>
                <li>Usa una pulsera antiestática siempre que sea posible</li>
                <li>Trabaja sobre una superficie limpia, seca y no conductora</li>
                <li>Organiza y etiqueta los tornillos para no perderlos ni confundirlos</li>
                <li>Toma fotos durante el desarmado para recordar el orden de montaje</li>
            </ul>

            <aside>
                <h3>Advertencia de seguridad</h3>
                <p>
                    No abras la carcasa metálica de una fuente de poder.
                    Sus componentes internos pueden conservar cargas
                    eléctricas peligrosas incluso después de desconectarla.
                    Las reparaciones internas deben quedar en manos
                    de personal especializado.
                </p>
            </aside>
        </section>

        <section>
            <h2>Pasos principales</h2>
            <p>
                Para realizar una sustitución de hardware es necesario
                comprobar previamente la compatibilidad de los componentes
                y seguir las indicaciones del fabricante.
            </p>

            <ol class="steps">
                <li>Identifica el componente exacto y verifica compatibilidad (modelo, velocidad, factor de forma)</li>
                <li>Consulta el manual de servicio de tu equipo (especialmente en laptops)</li>
                <li>Retira el componente antiguo con cuidado, sin forzar conectores</li>
                <li>Inserta el nuevo componente asegurando la orientación correcta (muescas, llaves, etc.)</li>
                <li>Fija correctamente, vuelve a conectar cables y cierra el equipo</li>
                <li>Enciende y verifica el reconocimiento del componente en el sistema</li>
            </ol>

            <div class="step-information">
                <h3>Comprobaciones posteriores</h3>
                <p>
                    Después de una sustitución, es importante comprobar
                    que el equipo encienda correctamente y que los
                    componentes reciban alimentación.
                </p>

                <ul>
                    <li>Verificar el funcionamiento general del equipo.</li>
                    <li>Comprobar que no existan conexiones sueltas.</li>
                    <li>Revisar que los ventiladores funcionen correctamente.</li>
                    <li>Observar posibles reinicios o apagados inesperados.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>Herramientas recomendadas</h2>
            <p>
                Para las tareas de mantenimiento externo y sustitución
                de una fuente de poder se recomienda contar con
                herramientas adecuadas.
            </p>

            <div class="table-wrap">
                <table>
                    <caption>Herramientas utilizadas en mantenimiento de hardware</caption>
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

        <section>
            <h2>Características de una fuente de poder</h2>

            <p>
                Existen diferentes características que deben considerarse
                al elegir una fuente de alimentación para una computadora.
            </p>

            <div>
                <h3>Potencia en watts</h3>
                <p>
                    Indica la cantidad de energía que la fuente puede
                    proporcionar. Debe ser adecuada para los componentes
                    instalados en el equipo.
                </p>
            </div>

            <div>
                <h3>Certificación de eficiencia</h3>
                <p>
                    Las certificaciones 80 PLUS identifican diferentes
                    niveles de eficiencia energética bajo condiciones
                    de prueba determinadas.
                </p>
            </div>

            <div>
                <h3>Conectores de alimentación</h3>
                <p>
                    Las fuentes pueden incluir conectores para la placa
                    madre, procesador, tarjeta gráfica y almacenamiento.
                </p>
            </div>

            <div>
                <h3>Formato físico</h3>
                <p>
                    Es importante comprobar que las dimensiones de la
                    fuente sean compatibles con el gabinete.
                </p>
            </div>
        </section>

        <section>
            <h2>Problemas frecuentes</h2>

            <ul>
                <li>
                    <strong>Apagados inesperados:</strong>
                    pueden estar relacionados con problemas de alimentación.
                </li>
                <li>
                    <strong>La computadora no enciende:</strong>
                    puede existir una falla en la fuente o en otro componente.
                </li>
                <li>
                    <strong>Reinicios constantes:</strong>
                    pueden indicar inestabilidad del sistema.
                </li>
                <li>
                    <strong>Ruido anormal:</strong>
                    puede estar relacionado con el ventilador de refrigeración.
                </li>
            </ul>
        </section>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>
                <strong>Recomendación importante:</strong>
                <p>
                    Si no te sientes seguro realizando esta operación,
                    es preferible llevar el equipo a un técnico calificado.
                    Algunas intervenciones pueden anular la garantía
                    del fabricante.
                </p>
            </div>
        </aside>

        <footer class="content-footer">
            <p>TechFix Pro - Mantenimiento y reparación de hardware.</p>
            <p>La alimentación eléctrica es fundamental para el funcionamiento de una computadora.</p>
        </footer>

    </article>

</div>
</main>

@endsection
