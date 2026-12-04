
@extends('layouts.app')

@section('title', 'Instalar o Cambiar SSD')
@section('meta_description', 'Guía profesional: Instalar o Cambiar SSD')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="#">Hardware</a> /
            <span>Instalar o Cambiar SSD</span>
        </div>
        <header>
            <h1>Instalar o Cambiar SSD</h1>
            <p>Procedimiento seguro para realizar este upgrade o reparación</p>
            <p>Guía de mantenimiento y actualización de almacenamiento</p>
        </header>
    </div>
</div>

<main>
<div class="container">
    <article class="content-box">

        <section>
            <h2>Precauciones de seguridad</h2>
            <p>
                Antes de comenzar cualquier procedimiento de mantenimiento,
                es importante preparar el espacio de trabajo y tomar medidas
                para proteger los componentes electrónicos.
            </p>

            <ul>
                <li>Desconecta completamente la alimentación y, si es laptop, retira la batería</li>
                <li>Usa una pulsera antiestática siempre que sea posible</li>
                <li>Trabaja sobre una superficie limpia, seca y no conductora</li>
                <li>Organiza y etiqueta los tornillos para no perderlos ni confundirlos</li>
                <li>Toma fotos durante el desarmado para recordar el orden de montaje</li>
            </ul>

            <aside>
                <h3>Importante</h3>
                <p>
                    Evita trabajar con el equipo conectado a la corriente
                    eléctrica y consulta siempre las recomendaciones
                    del fabricante.
                </p>
            </aside>
        </section>

        <section>
            <h2>Pasos principales</h2>
            <p>
                El procedimiento requiere atención y cuidado para evitar
                daños en el almacenamiento o en los conectores del equipo.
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
                <h3>Verificación del almacenamiento</h3>
                <p>
                    Después de la instalación, comprueba que el sistema
                    operativo reconozca correctamente la nueva unidad.
                </p>
                <p>
                    También puedes consultar la información del dispositivo
                    desde las herramientas de administración del sistema.
                </p>
            </div>
        </section>

        <section>
            <h2>Herramientas recomendadas</h2>
            <p>
                Contar con herramientas adecuadas facilita las tareas
                de mantenimiento y reduce el riesgo de dañar la carcasa
                o los componentes internos.
            </p>

            <div class="table-wrap">
                <table>
                    <caption>Herramientas necesarias para el mantenimiento</caption>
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

        <section class="additional-information">
            <h2>Información adicional</h2>

            <div>
                <h3>Tipos de unidades SSD</h3>
                <p>
                    Existen diferentes formatos de unidades de estado sólido.
                    Entre los más conocidos se encuentran SATA de 2.5 pulgadas
                    y M.2 NVMe.
                </p>
            </div>

            <div>
                <h3>Compatibilidad</h3>
                <p>
                    Antes de adquirir una unidad nueva, verifica que la
                    computadora admita el formato y la interfaz del SSD.
                </p>
            </div>

            <div>
                <h3>Comprobación final</h3>
                <p>
                    Revisa que el equipo encienda correctamente y que
                    el almacenamiento aparezca disponible en el sistema.
                </p>
            </div>
        </section>

        <section>
            <div class="alert alert-info">
                <span class="alert-icon">ℹ️</span>
                <div>
                    <strong>Recomendación:</strong>
                    <p>
                        Si no te sientes seguro realizando esta operación,
                        es preferible llevar el equipo a un técnico calificado.
                        Algunas intervenciones pueden anular la garantía
                        del fabricante.
                    </p>
                </div>
            </div>
        </section>

        <footer class="content-footer">
            <p>Guía de mantenimiento de hardware.</p>
            <p>Realiza siempre las revisiones correspondientes antes de intervenir tu equipo.</p>
        </footer>

    </article>
</div>
</main>

@endsection
