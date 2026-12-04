
@extends('layouts.app')

@section('title', 'Reparación de Pantalla')
@section('meta_description', 'Guía profesional: Reparación de Pantalla')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Hardware / Reparación de Pantalla
        </div>
        <h1>Reparación de Pantalla</h1>
        <p>Procedimiento seguro para realizar este upgrade o reparación</p>
    </div>
</div>

<main>
    <div class="container">
        <div class="content-box">

            <section>
                <h2>Introducción a la reparación de pantallas</h2>
                <p>
                    La pantalla es uno de los componentes principales
                    de una computadora portátil, ya que permite visualizar
                    la información generada por el sistema.
                </p>

                <p>
                    Una pantalla dañada puede presentar problemas de
                    imagen, líneas verticales, parpadeos, manchas,
                    iluminación irregular o ausencia total de imagen.
                </p>

                <p>
                    Antes de realizar una reparación, es importante
                    identificar el tipo de pantalla, conocer el modelo
                    del equipo y determinar si el problema realmente
                    se encuentra en el panel.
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
                    <strong>Importante:</strong> Las pantallas y sus
                    conectores son componentes delicados. Evita aplicar
                    presión excesiva sobre el panel o doblar los cables
                    flexibles.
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
                <h2>Tipos de pantallas para computadoras</h2>
                <p>
                    Existen diferentes tecnologías de visualización.
                    Conocer sus características ayuda a seleccionar
                    un reemplazo compatible.
                </p>

                <h3>Pantallas LCD</h3>
                <p>
                    Las pantallas LCD utilizan cristales líquidos para
                    formar imágenes y necesitan un sistema de iluminación
                    para que el contenido sea visible.
                </p>

                <h3>Pantallas LED</h3>
                <p>
                    En los equipos comerciales, el término LED suele
                    referirse a pantallas LCD que utilizan iluminación
                    mediante diodos emisores de luz.
                </p>

                <h3>Pantallas OLED</h3>
                <p>
                    Las pantallas OLED utilizan píxeles que generan
                    su propia luz, ofreciendo altos niveles de contraste
                    y negros profundos.
                </p>
            </section>

            <section>
                <h2>Problemas frecuentes de una pantalla</h2>
                <ul>
                    <li>La pantalla permanece completamente negra.</li>
                    <li>Aparecen líneas verticales u horizontales.</li>
                    <li>La imagen presenta parpadeos constantes.</li>
                    <li>Existen manchas o zonas con iluminación irregular.</li>
                    <li>La imagen aparece distorsionada.</li>
                    <li>La pantalla se apaga al mover la tapa de la laptop.</li>
                    <li>El panel presenta grietas o daños físicos.</li>
                </ul>

                <p>
                    Estos síntomas no siempre indican que el panel
                    esté dañado. También pueden estar relacionados
                    con el cable de video, la tarjeta gráfica,
                    la alimentación o la configuración del sistema.
                </p>
            </section>

            <section>
                <h2>Diagnóstico inicial</h2>
                <p>
                    Antes de sustituir una pantalla, es recomendable
                    realizar algunas comprobaciones para identificar
                    el origen del problema.
                </p>

                <ol>
                    <li>Observar si el equipo enciende correctamente.</li>
                    <li>Comprobar si existen indicadores luminosos o sonidos de inicio.</li>
                    <li>Verificar si el problema aparece desde el arranque.</li>
                    <li>Comprobar el funcionamiento con un monitor externo compatible, cuando sea posible.</li>
                    <li>Revisar si existen daños físicos visibles en el panel.</li>
                    <li>Consultar el manual de servicio del fabricante.</li>
                </ol>

                <p>
                    Si el monitor externo muestra una imagen normal,
                    puede existir un problema relacionado con la
                    pantalla integrada o su conexión, aunque esto
                    no constituye por sí solo un diagnóstico definitivo.
                </p>
            </section>

            <section>
                <h2>Compatibilidad de la pantalla de reemplazo</h2>
                <p>
                    No todas las pantallas tienen las mismas
                    dimensiones, conexiones o características.
                    Es necesario comprobar los datos técnicos
                    antes de seleccionar un repuesto.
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
                                <td>Tamaño</td>
                                <td>Dimensiones físicas del panel.</td>
                            </tr>
                            <tr>
                                <td>Resolución</td>
                                <td>Cantidad de píxeles admitida.</td>
                            </tr>
                            <tr>
                                <td>Conector</td>
                                <td>Tipo y número de pines de conexión.</td>
                            </tr>
                            <tr>
                                <td>Frecuencia</td>
                                <td>Frecuencia de actualización compatible.</td>
                            </tr>
                            <tr>
                                <td>Tecnología</td>
                                <td>Tipo de panel utilizado.</td>
                            </tr>
                            <tr>
                                <td>Montaje</td>
                                <td>Posición de soportes y puntos de fijación.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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
                                <td>Paño de microfibra</td>
                                <td>Limpiar superficies sin rayarlas.</td>
                            </tr>
                            <tr>
                                <td>Linterna de inspección</td>
                                <td>Observar conectores y zonas pequeñas.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <h2>Cuidados posteriores a la reparación</h2>
                <ul>
                    <li>Evita presionar directamente el centro de la pantalla.</li>
                    <li>Limpia el panel con productos adecuados para pantallas.</li>
                    <li>No coloques objetos pesados sobre la laptop.</li>
                    <li>Evita cerrar la tapa cuando existan objetos sobre el teclado.</li>
                    <li>Transporta el equipo utilizando una funda protectora.</li>
                    <li>Comprueba que la imagen se visualice correctamente después de una reparación.</li>
                </ul>
            </section>

            <section>
                <h2>Errores comunes durante la reparación</h2>
                <ul>
                    <li>Comprar una pantalla únicamente por su tamaño.</li>
                    <li>No comprobar el modelo exacto del equipo.</li>
                    <li>Forzar los conectores del cable de video.</li>
                    <li>Aplicar presión excesiva sobre el panel.</li>
                    <li>Utilizar herramientas metálicas para retirar piezas delicadas.</li>
                    <li>Ignorar las recomendaciones del fabricante.</li>
                    <li>Confundir una falla de tarjeta gráfica con una falla de pantalla.</li>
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
                    <p>
                        La sustitución de una pantalla requiere especial
                        cuidado con los conectores y componentes internos.
                    </p>
                </div>
            </aside>

            <section>
                <h2>Conclusión</h2>
                <p>
                    La reparación de una pantalla requiere identificar
                    correctamente el problema y seleccionar un repuesto
                    compatible con el equipo.
                </p>
                <p>
                    Un diagnóstico adecuado permite evitar gastos
                    innecesarios y reducir el riesgo de provocar daños
                    adicionales durante el mantenimiento.
                </p>
            </section>

            <footer>
                <p>
                    Guía informativa de reparación y mantenimiento
                    de pantallas para computadoras.
                </p>
            </footer>

        </div>
    </div>
</main>

@endsection
