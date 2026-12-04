
@extends('layouts.app')

@section('title', 'Pasos Detallados — Pasta Térmica')
@section('meta_description', 'Guía profesional para cambiar la pasta térmica del procesador')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Pasta Térmica / Pasos Detallados — Pasta Térmica</div>
        <h1>Pasos Detallados — Pasta Térmica</h1>
        <p>Procedimiento completo para mejorar las temperaturas de tu CPU</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <section>
            <h2>¿Qué es la pasta térmica y por qué se cambia?</h2>
            <p>La pasta térmica es el compuesto que mejora la transferencia de calor entre el procesador (CPU) y el disipador. Con el tiempo se seca, se agrieta y pierde efectividad, provocando temperaturas altas y reducción de rendimiento (thermal throttling).</p>

            <p>Este material permite mejorar el contacto entre las superficies del procesador y el disipador. Su aplicación adecuada contribuye a que el calor generado durante el funcionamiento del equipo pueda transferirse de manera más eficiente al sistema de refrigeración.</p>

            <h3>Importancia del mantenimiento térmico</h3>
            <p>El mantenimiento del sistema de refrigeración ayuda a conservar la estabilidad de la computadora. Una refrigeración deficiente puede provocar temperaturas elevadas, ruido excesivo de los ventiladores y disminución del rendimiento.</p>
        </section>

        <section>
            <h3>Síntomas de pasta térmica degradada</h3>
            <ul>
                <li>Sobrecalentamiento frecuente incluso en tareas ligeras</li>
                <li>Apagados inesperados o reinicios</li>
                <li>Ventiladores girando a máxima velocidad constantemente</li>
                <li>Bajadas de rendimiento (CPU throttling)</li>
            </ul>

            <p>Estos síntomas pueden indicar problemas de refrigeración, aunque también pueden tener otras causas. Es recomendable comprobar el estado de los ventiladores, la acumulación de polvo y las temperaturas antes de realizar el cambio.</p>

            <aside>
                <h4>Importante</h4>
                <p>No todos los problemas de temperatura se solucionan cambiando la pasta térmica. También puede existir un problema con el disipador, los ventiladores o la circulación de aire dentro del gabinete.</p>
            </aside>
        </section>

        <section>
            <h2>Materiales necesarios</h2>
            <ul>
                <li>Pasta térmica de calidad (Arctic MX-4, Noctua NT-H1, Thermal Grizzly Kryonaut…)</li>
                <li>Alcohol isopropílico 90 % o superior</li>
                <li>Paños de microfibra o papel sin pelusa</li>
                <li>Juego de destornilladores de precisión</li>
                <li>Espátula plástica (opcional, para repartir)</li>
            </ul>

            <h3>Preparación del espacio de trabajo</h3>
            <p>Antes de comenzar, prepara una superficie limpia, estable y bien iluminada. Organiza las herramientas para evitar perder tornillos o confundir las piezas durante el mantenimiento.</p>

            <ul>
                <li>Utiliza una mesa despejada.</li>
                <li>Mantén los líquidos alejados de los componentes electrónicos.</li>
                <li>Ten un recipiente pequeño para guardar los tornillos.</li>
                <li>Evita trabajar sobre superficies que acumulen electricidad estática.</li>
                <li>Consulta el manual del fabricante de tu computadora.</li>
            </ul>
        </section>

        <section>
            <h2>Proceso paso a paso</h2>
            <p>El siguiente procedimiento describe las etapas generales del cambio de pasta térmica. La disposición de los componentes y el método de desmontaje pueden variar dependiendo del modelo del equipo.</p>

            <ol class="steps">
                <li>
                    <strong>Apagar y desconectar completamente la computadora (y quitar batería si es laptop)</strong>
                    <p>Apaga el sistema correctamente, desconecta el cable de alimentación y todos los periféricos. Si se trata de una laptop, sigue las indicaciones del fabricante para desconectar la batería interna o retirar la batería extraíble cuando corresponda.</p>
                </li>

                <li>
                    <strong>Abrir el equipo y localizar el disipador del procesador</strong>
                    <p>Retira únicamente las cubiertas necesarias siguiendo el manual del equipo. Identifica el sistema de refrigeración y localiza el disipador que está en contacto con el procesador.</p>
                </li>

                <li>
                    <strong>Retirar el disipador con cuidado (suelta los tornillos en forma de cruz)</strong>
                    <p>Identifica los mecanismos de sujeción y sigue el orden de desmontaje indicado por el fabricante. Evita ejercer fuerza excesiva o mover componentes que no sean necesarios para el mantenimiento.</p>
                </li>

                <li>
                    <strong>Limpiar toda la pasta vieja del CPU y de la base del disipador con alcohol</strong>
                    <p>Retira los residuos de pasta térmica utilizando un paño sin pelusa y una pequeña cantidad de alcohol isopropílico. Espera a que las superficies estén completamente secas antes de continuar.</p>
                </li>

                <li>
                    <strong>Aplicar una cantidad pequeña de pasta nueva (tamaño de un grano de arroz o un guisante)</strong>
                    <p>Aplica una cantidad moderada de compuesto térmico en el centro de la superficie del procesador, siguiendo las recomendaciones del fabricante de la pasta y del procesador.</p>
                </li>

                <li>
                    <strong>Recolocar el disipador y apretar los tornillos en forma de cruz, de forma uniforme</strong>
                    <p>Coloca el disipador en su posición correcta y asegúrate de que quede asentado uniformemente. Respeta el orden y las indicaciones de fijación del fabricante.</p>
                </li>

                <li>
                    <strong>Reensamblar el equipo y verificar temperaturas con software (HWMonitor, Core Temp)</strong>
                    <p>Comprueba que los conectores estén correctamente colocados y que no queden herramientas dentro del equipo. Después de cerrar el sistema, inicia la computadora y revisa las temperaturas.</p>
                </li>
            </ol>
        </section>

        <section>
            <h2>Comprobaciones durante el procedimiento</h2>
            <p>En cada etapa es importante verificar que el trabajo se esté realizando correctamente. Esto permite detectar errores antes de volver a utilizar la computadora.</p>

            <table>
                <thead>
                    <tr>
                        <th>Etapa</th>
                        <th>Qué comprobar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Preparación</td>
                        <td>Equipo apagado y desconectado.</td>
                    </tr>
                    <tr>
                        <td>Desmontaje</td>
                        <td>Seguir las instrucciones del fabricante.</td>
                    </tr>
                    <tr>
                        <td>Limpieza</td>
                        <td>Superficies sin residuos visibles y completamente secas.</td>
                    </tr>
                    <tr>
                        <td>Aplicación</td>
                        <td>Cantidad adecuada de pasta térmica.</td>
                    </tr>
                    <tr>
                        <td>Instalación</td>
                        <td>Disipador colocado correctamente.</td>
                    </tr>
                    <tr>
                        <td>Prueba final</td>
                        <td>Temperaturas y funcionamiento estables.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <div><strong>Consejo clave:</strong> No apliques demasiada pasta. Una capa delgada y uniforme es suficiente. El exceso puede derramarse sobre la placa y causar problemas.</div>
        </div>

        <section>
            <h2>Verificación después del cambio</h2>
            <p>Una vez finalizado el mantenimiento, es necesario comprobar que el procesador y el sistema de refrigeración funcionen correctamente.</p>

            <h3>Revisión inicial</h3>
            <ul>
                <li>Comprueba que el equipo encienda con normalidad.</li>
                <li>Verifica que los ventiladores funcionen correctamente.</li>
                <li>Comprueba que no existan ruidos inusuales.</li>
                <li>Observa si aparecen mensajes de error durante el arranque.</li>
                <li>Revisa las temperaturas del procesador.</li>
            </ul>

            <h3>Software de monitorización</h3>
            <div class="tool-list">
                <article>
                    <h4>HWMonitor</h4>
                    <p>Permite consultar las temperaturas, voltajes y otros datos de funcionamiento de los componentes compatibles.</p>
                </article>

                <article>
                    <h4>Core Temp</h4>
                    <p>Proporciona información sobre la temperatura de los núcleos del procesador.</p>
                </article>

                <article>
                    <h4>Administrador de tareas</h4>
                    <p>Permite observar el porcentaje de utilización del procesador y otros recursos del sistema.</p>
                </article>
            </div>
        </section>

        <section>
            <h2>Errores frecuentes durante el cambio</h2>
            <ul>
                <li>Aplicar demasiada pasta térmica.</li>
                <li>Utilizar productos de limpieza inadecuados.</li>
                <li>Dejar residuos del compuesto térmico anterior.</li>
                <li>Instalar incorrectamente el disipador.</li>
                <li>Olvidar conectar el ventilador del procesador.</li>
                <li>Forzar tornillos o mecanismos de sujeción.</li>
                <li>Manipular componentes sin tomar precauciones contra la electricidad estática.</li>
            </ul>

            <p>La mayoría de estos errores pueden evitarse trabajando con paciencia, utilizando herramientas apropiadas y consultando la documentación del fabricante.</p>
        </section>

        <section>
            <h2>Precauciones de seguridad</h2>
            <div class="alert alert-warning">
                <strong>Antes de realizar el mantenimiento:</strong>
                <ul>
                    <li>Desconecta completamente el equipo de la alimentación eléctrica.</li>
                    <li>No manipules componentes con las manos húmedas.</li>
                    <li>No viertas alcohol directamente sobre la placa madre.</li>
                    <li>Evita tocar contactos eléctricos y conexiones delicadas.</li>
                    <li>No utilices herramientas metálicas para retirar residuos cerca de componentes sensibles.</li>
                    <li>No abras la fuente de alimentación.</li>
                    <li>Si no tienes experiencia desmontando una laptop, solicita ayuda a un técnico especializado.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>¿Cada cuánto se debe cambiar?</h2>
            <details open>
                <summary>¿Cada cuánto se debe cambiar?</summary>
                <p>En uso normal, cada 2 o 3 años. Si el equipo se usa para gaming o trabajo pesado, puede ser necesario hacerlo antes. También conviene cambiarla siempre que se retire el disipador.</p>
            </details>

            <details>
                <summary>¿Es necesario cambiar la pasta térmica si el equipo no se sobrecalienta?</summary>
                <p>No necesariamente. Si las temperaturas son normales y el sistema funciona correctamente, no siempre existe la necesidad de reemplazar el compuesto térmico.</p>
            </details>

            <details>
                <summary>¿Puedo utilizar cualquier pasta térmica?</summary>
                <p>Es recomendable elegir un compuesto diseñado para refrigeración de procesadores y comprobar su compatibilidad con el equipo.</p>
            </details>

            <details>
                <summary>¿Qué ocurre si el procesador continúa calentándose?</summary>
                <p>Es necesario revisar otros elementos del sistema de refrigeración, como el disipador, los ventiladores, la circulación de aire y la correcta instalación de los componentes.</p>
            </details>
        </section>

        <section>
            <h2>Conclusión</h2>
            <p>Cambiar la pasta térmica es una tarea de mantenimiento que puede contribuir a mejorar la transferencia de calor entre el procesador y el disipador. Sin embargo, requiere atención, herramientas adecuadas y conocimientos básicos sobre los componentes de una computadora.</p>

            <p>Seguir las recomendaciones del fabricante y verificar el funcionamiento del equipo después del procedimiento ayuda a prevenir errores y conservar un sistema de refrigeración adecuado.</p>
        </section>

    </div>
</div>
</main>

@endsection
