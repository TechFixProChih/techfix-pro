
@extends('layouts.app')

@section('title', 'Diagnóstico de Placa Madre')
@section('meta_description', 'Guía profesional: Diagnóstico de Placa Madre')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Hardware / Diagnóstico de Placa Madre
        </div>
        <h1>Diagnóstico de Placa Madre</h1>
        <p>Procedimiento seguro para realizar este upgrade o reparación</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section>
                <h2>Introducción al diagnóstico</h2>
                <p>
                    La placa madre, también conocida como motherboard,
                    es uno de los componentes más importantes de una
                    computadora. Su función principal es conectar y
                    permitir la comunicación entre el procesador,
                    la memoria RAM, el almacenamiento y los demás
                    dispositivos del equipo.
                </p>

                <p>
                    Cuando presenta una falla, la computadora puede
                    mostrar diferentes síntomas, como problemas de
                    encendido, reinicios inesperados, ausencia de imagen
                    o dispositivos que no son reconocidos.
                </p>

                <p>
                    Antes de reemplazar cualquier componente, es
                    importante realizar una revisión ordenada para
                    identificar el posible origen del problema.
                </p>
            </section>

            <section>
                <h2>Precauciones de seguridad</h2>
                <ul>
                    <li>Desconecta completamente la alimentación y, si es laptop, retira la batería</li>
                    <li>Usa una pulsera antiestática siempre que sea posible</li>
                    <li>Trabaja sobre una superficie limpia, seca y no conductora</li>
                    <li>Organiza y etiqueta los tornillos para no perderlos ni confundirlos</li>
                    <li>Toma fotos durante el desarmado para recordar el orden de montaje</li>
                </ul>

                <p>
                    <strong>Importante:</strong> No manipules la placa
                    madre mientras el equipo esté conectado a la corriente.
                    Si no tienes experiencia, evita desmontar componentes
                    delicados.
                </p>
            </section>

            <section>
                <h2>Pasos principales</h2>
                <ol class="steps">
                    <li>Identifica el componente exacto y verifica compatibilidad (modelo, velocidad, factor de forma)</li>
                    <li>Consulta el manual de servicio de tu equipo (especialmente en laptops)</li>
                    <li>Retira el componente antiguo con cuidado, sin forzar conectores</li>
                    <li>Inserta el nuevo componente asegurando la orientación correcta (muescas, llaves, etc.)</li>
                    <li>Fija correctamente, vuelve a conectar cables y cierra el equipo</li>
                    <li>Enciende y verifica el reconocimiento del componente en el sistema</li>
                </ol>
            </section>

            <section>
                <h2>Síntomas frecuentes de una falla</h2>
                <p>
                    Algunos problemas pueden estar relacionados con la
                    placa madre, aunque también pueden tener su origen
                    en otros componentes.
                </p>

                <ul>
                    <li>La computadora no enciende.</li>
                    <li>El equipo se reinicia sin motivo aparente.</li>
                    <li>No se muestra imagen al iniciar.</li>
                    <li>Los puertos USB dejan de reconocer dispositivos.</li>
                    <li>La memoria RAM no es detectada correctamente.</li>
                    <li>El equipo presenta errores durante el arranque.</li>
                    <li>Se escuchan códigos de sonido de diagnóstico, si el equipo dispone de esa función.</li>
                </ul>
            </section>

            <section>
                <h2>Inspección visual de la placa madre</h2>
                <p>
                    Una inspección visual puede ayudar a identificar
                    señales de daño físico. Debe realizarse con el equipo
                    completamente desconectado y sin manipular circuitos
                    energizados.
                </p>

                <h3>Elementos que se pueden revisar</h3>
                <ul>
                    <li>Conectores que presenten daños visibles.</li>
                    <li>Componentes aparentemente desprendidos.</li>
                    <li>Marcas de corrosión o humedad.</li>
                    <li>Condensadores con deformaciones visibles.</li>
                    <li>Acumulación excesiva de polvo.</li>
                    <li>Conectores de alimentación mal colocados.</li>
                </ul>

                <p>
                    Si observas quemaduras, corrosión importante o daños
                    físicos en los circuitos, suspende la revisión y
                    solicita ayuda de un técnico especializado.
                </p>
            </section>

            <section>
                <h2>Herramientas recomendadas</h2>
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
                            <tr>
                                <td>Linterna de inspección</td>
                                <td>Observar conectores y componentes pequeños</td>
                            </tr>
                            <tr>
                                <td>Manual del fabricante</td>
                                <td>Consultar especificaciones y procedimientos</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <h2>Comprobaciones básicas</h2>
                <p>
                    Antes de considerar que la placa madre está dañada,
                    conviene comprobar algunos aspectos generales del
                    equipo.
                </p>

                <ol>
                    <li>Verificar que el cable de alimentación esté correctamente conectado.</li>
                    <li>Comprobar que los conectores externos no presenten daños visibles.</li>
                    <li>Consultar si existen indicadores luminosos o códigos de diagnóstico.</li>
                    <li>Revisar las especificaciones del fabricante.</li>
                    <li>Determinar si el problema también podría estar relacionado con la memoria RAM, la fuente de alimentación u otro componente.</li>
                </ol>
            </section>

            <section>
                <h2>Compatibilidad de la placa madre</h2>
                <p>
                    Cuando se necesita sustituir una placa madre, es
                    indispensable comprobar que sea compatible con los
                    demás componentes de la computadora.
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Característica</th>
                                <th>Aspecto que se debe verificar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Socket</td>
                                <td>Compatibilidad con el procesador.</td>
                            </tr>
                            <tr>
                                <td>Memoria RAM</td>
                                <td>Tipo y generación admitida.</td>
                            </tr>
                            <tr>
                                <td>Factor de forma</td>
                                <td>Dimensiones compatibles con el gabinete.</td>
                            </tr>
                            <tr>
                                <td>Alimentación</td>
                                <td>Conectores requeridos por la placa.</td>
                            </tr>
                            <tr>
                                <td>Almacenamiento</td>
                                <td>Conexiones SATA y ranuras M.2 disponibles.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <h2>Errores comunes durante el diagnóstico</h2>
                <ul>
                    <li>Reemplazar la placa madre sin comprobar primero otros componentes.</li>
                    <li>Manipular circuitos sin protección contra electricidad estática.</li>
                    <li>Forzar conectores o cables durante el desmontaje.</li>
                    <li>Utilizar herramientas inadecuadas.</li>
                    <li>Ignorar las indicaciones del fabricante.</li>
                    <li>Confundir una falla de alimentación con una avería de la placa madre.</li>
                </ul>
            </section>

            <section>
                <h2>Recomendaciones después del diagnóstico</h2>
                <p>
                    Una vez identificado el posible problema, registra
                    los resultados de la revisión y determina si es
                    necesario realizar una reparación especializada
                    o sustituir algún componente.
                </p>

                <ul>
                    <li>Conserva los datos del modelo de la placa madre.</li>
                    <li>Registra los síntomas observados.</li>
                    <li>Consulta la garantía del equipo.</li>
                    <li>Utiliza componentes compatibles y de calidad.</li>
                    <li>Comprueba el funcionamiento general después de cualquier reparación autorizada.</li>
                </ul>
            </section>

            <aside class="alert alert-info">
                <span class="alert-icon">ℹ️</span>
                <div>
                    <strong>Recomendación profesional</strong>
                    <p>
                        Si no te sientes seguro realizando esta operación,
                        es preferible llevar el equipo a un técnico calificado.
                        Algunas intervenciones pueden anular la garantía
                        del fabricante.
                    </p>
                </div>
            </aside>

            <section>
                <h2>Conclusión</h2>
                <p>
                    El diagnóstico de una placa madre requiere paciencia,
                    observación y conocimientos básicos de hardware.
                    Identificar correctamente los síntomas y descartar
                    otras posibles causas permite evitar reemplazos
                    innecesarios y reducir el riesgo de dañar otros
                    componentes.
                </p>
                <p>
                    La seguridad debe ser siempre la prioridad durante
                    cualquier procedimiento de mantenimiento o reparación.
                </p>
            </section>

            <footer>
                <p>
                    Guía de diagnóstico de hardware para mantenimiento
                    y reparación de computadoras.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
