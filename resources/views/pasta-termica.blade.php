
@extends('layouts.app')

@section('title', 'Cambiar Pasta Térmica')
@section('meta_description', 'Guía profesional para cambiar la pasta térmica del procesador')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb"><a href="/">Inicio</a> / Pasta Térmica / Cambiar Pasta Térmica</div>
        <h1>Cambiar Pasta Térmica</h1>
        <p>Procedimiento completo para mejorar las temperaturas de tu CPU</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <section>
            <h2>¿Qué es la pasta térmica y por qué se cambia?</h2>
            <p>La pasta térmica es el compuesto que mejora la transferencia de calor entre el procesador (CPU) y el disipador. Con el tiempo se seca, se agrieta y pierde efectividad, provocando temperaturas altas y reducción de rendimiento (thermal throttling).</p>

            <p>Este compuesto permite mejorar el contacto térmico entre las superficies del procesador y el disipador. Su función es facilitar la transferencia del calor generado por el CPU hacia el sistema de refrigeración.</p>

            <h3>Importancia de cambiar la pasta térmica</h3>
            <p>Un mantenimiento adecuado puede contribuir a mantener temperaturas estables, evitar reducciones de rendimiento relacionadas con el calor y conservar el funcionamiento correcto del sistema de refrigeración.</p>

            <p>Sin embargo, no todos los problemas térmicos se solucionan reemplazando la pasta. También es necesario considerar el estado de los ventiladores, el disipador y la circulación de aire.</p>
        </section>

        <section>
            <h3>Síntomas de pasta térmica degradada</h3>
            <ul>
                <li>Sobrecalentamiento frecuente incluso en tareas ligeras</li>
                <li>Apagados inesperados o reinicios</li>
                <li>Ventiladores girando a máxima velocidad constantemente</li>
                <li>Bajadas de rendimiento (CPU throttling)</li>
            </ul>

            <h4>Otros aspectos que debes observar</h4>
            <ul>
                <li>Temperaturas elevadas durante actividades habituales.</li>
                <li>Ruido excesivo del sistema de refrigeración.</li>
                <li>Variaciones importantes de temperatura.</li>
                <li>Reducción del rendimiento durante sesiones prolongadas.</li>
            </ul>

            <aside>
                <h4>Recomendación</h4>
                <p>Antes de cambiar la pasta térmica, comprueba que el problema realmente esté relacionado con la refrigeración del procesador. El polvo acumulado o un ventilador defectuoso también pueden provocar temperaturas elevadas.</p>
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

            <h3>Función de los materiales</h3>
            <table>
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Utilidad</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pasta térmica</td>
                        <td>Mejorar la transferencia de calor entre el procesador y el disipador.</td>
                    </tr>
                    <tr>
                        <td>Alcohol isopropílico</td>
                        <td>Facilitar la limpieza de los residuos de pasta térmica.</td>
                    </tr>
                    <tr>
                        <td>Paños de microfibra</td>
                        <td>Limpiar las superficies sin desprender fibras.</td>
                    </tr>
                    <tr>
                        <td>Destornilladores</td>
                        <td>Retirar los tornillos y mecanismos de sujeción correspondientes.</td>
                    </tr>
                    <tr>
                        <td>Espátula plástica</td>
                        <td>Distribuir el compuesto cuando el fabricante lo recomiende.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Preparación antes de comenzar</h2>
            <p>Antes de desmontar cualquier componente, es importante preparar el espacio de trabajo y comprobar que se cuenta con las herramientas necesarias.</p>

            <h3>Recomendaciones iniciales</h3>
            <ul>
                <li>Apagar completamente la computadora.</li>
                <li>Desconectar el cable de alimentación.</li>
                <li>Retirar los periféricos conectados.</li>
                <li>Trabajar sobre una superficie limpia y estable.</li>
                <li>Evitar superficies que acumulen electricidad estática.</li>
                <li>Consultar el manual del fabricante.</li>
            </ul>

            <p>En el caso de una laptop, el desmontaje puede ser más complejo debido a la distribución interna de sus componentes. Algunos modelos requieren procedimientos específicos para acceder al sistema de refrigeración.</p>
        </section>

        <section>
            <h2>Proceso paso a paso</h2>
            <p>El procedimiento general para cambiar la pasta térmica consta de varias etapas. Es importante realizarlas con cuidado y respetar las indicaciones del fabricante del equipo.</p>

            <ol class="steps">
                <li>
                    <strong>Apagar y desconectar completamente la computadora (y quitar batería si es laptop)</strong>
                    <p>Apaga el equipo correctamente y desconecta la alimentación eléctrica. En las laptops, sigue las instrucciones del fabricante para desconectar la batería interna o retirar la batería extraíble cuando corresponda.</p>
                </li>

                <li>
                    <strong>Abrir el equipo y localizar el disipador del procesador</strong>
                    <p>Identifica la ubicación del sistema de refrigeración. Consulta el manual del modelo para conocer cómo acceder al disipador sin dañar las cubiertas ni los componentes internos.</p>
                </li>

                <li>
                    <strong>Retirar el disipador con cuidado (suelta los tornillos en forma de cruz)</strong>
                    <p>Identifica los mecanismos de fijación y sigue el orden recomendado por el fabricante. No fuerces los tornillos ni intentes retirar piezas que no sean necesarias para el mantenimiento.</p>
                </li>

                <li>
                    <strong>Limpiar toda la pasta vieja del CPU y de la base del disipador con alcohol</strong>
                    <p>Retira los residuos utilizando un paño sin pelusa y una pequeña cantidad de alcohol isopropílico. Evita que el líquido llegue a otros componentes y espera a que las superficies estén completamente secas.</p>
                </li>

                <li>
                    <strong>Aplicar una cantidad pequeña de pasta nueva (tamaño de un grano de arroz o un guisante)</strong>
                    <p>Aplica una cantidad moderada en el centro del procesador. La cantidad y el método de distribución pueden variar según el tamaño del procesador y las indicaciones del fabricante.</p>
                </li>

                <li>
                    <strong>Recolocar el disipador y apretar los tornillos en forma de cruz, de forma uniforme</strong>
                    <p>Coloca nuevamente el disipador en su posición y asegúrate de que quede asentado correctamente. Sigue el orden de fijación indicado para evitar una presión desigual.</p>
                </li>

                <li>
                    <strong>Reensamblar el equipo y verificar temperaturas con software (HWMonitor, Core Temp)</strong>
                    <p>Comprueba que las conexiones estén correctamente colocadas y que el ventilador del procesador esté conectado. Después, inicia el equipo y revisa las temperaturas mediante un programa de monitorización.</p>
                </li>
            </ol>
        </section>

        <section>
            <h2>Cómo comprobar que el cambio se realizó correctamente</h2>
            <p>Después de instalar el disipador y cerrar el equipo, realiza una revisión general antes de utilizar la computadora normalmente.</p>

            <h3>Comprobaciones físicas</h3>
            <ul>
                <li>El disipador debe estar correctamente colocado.</li>
                <li>Los tornillos deben estar fijados de acuerdo con las instrucciones del fabricante.</li>
                <li>Los ventiladores deben tener sus conexiones correspondientes.</li>
                <li>No deben quedar herramientas ni tornillos sueltos dentro del equipo.</li>
                <li>Las cubiertas deben estar correctamente instaladas.</li>
            </ul>

            <h3>Comprobaciones de funcionamiento</h3>
            <ul>
                <li>La computadora debe iniciar correctamente.</li>
                <li>El sistema operativo debe funcionar con normalidad.</li>
                <li>Las temperaturas deben mantenerse dentro de los límites especificados para el procesador.</li>
                <li>No deben aparecer ruidos mecánicos inusuales.</li>
            </ul>
        </section>

        <section>
            <h2>Programas para revisar las temperaturas</h2>
            <div class="tool-list">
                <article>
                    <h3>HWMonitor</h3>
                    <p>Permite consultar diferentes sensores del equipo, incluyendo temperaturas y otros valores de funcionamiento.</p>
                </article>

                <article>
                    <h3>Core Temp</h3>
                    <p>Proporciona información sobre la temperatura de los núcleos del procesador.</p>
                </article>

                <article>
                    <h3>Administrador de tareas</h3>
                    <p>Permite observar el porcentaje de utilización del procesador y otros recursos del sistema.</p>
                </article>
            </div>
        </section>

        <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <div><strong>Consejo clave:</strong> No apliques demasiada pasta. Una capa delgada y uniforme es suficiente. El exceso puede derramarse sobre la placa y causar problemas.</div>
        </div>

        <section>
            <h2>Errores comunes al cambiar la pasta térmica</h2>
            <ul>
                <li>Aplicar una cantidad excesiva de compuesto térmico.</li>
                <li>Utilizar productos que no están diseñados para este propósito.</li>
                <li>Dejar residuos de pasta anterior en las superficies.</li>
                <li>Colocar incorrectamente el disipador.</li>
                <li>Olvidar conectar el ventilador del procesador.</li>
                <li>Forzar tornillos o mecanismos de sujeción.</li>
                <li>Manipular componentes sin tomar precauciones contra la electricidad estática.</li>
            </ul>

            <p>Trabajar con paciencia y seguir las recomendaciones del fabricante ayuda a evitar estos problemas durante el mantenimiento.</p>
        </section>

        <section>
            <h2>Precauciones de seguridad</h2>
            <div class="alert alert-warning">
                <strong>Medidas importantes:</strong>
                <ul>
                    <li>Desconectar completamente el equipo antes de manipularlo.</li>
                    <li>No trabajar con las manos húmedas.</li>
                    <li>No aplicar líquidos directamente sobre la placa madre.</li>
                    <li>Evitar tocar los contactos eléctricos de los componentes.</li>
                    <li>No utilizar objetos metálicos para retirar residuos cerca de circuitos.</li>
                    <li>No abrir la fuente de alimentación.</li>
                    <li>Solicitar ayuda técnica si el desmontaje supera tus conocimientos.</li>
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
                <summary>¿Es necesario cambiarla si la computadora funciona correctamente?</summary>
                <p>No necesariamente. Si las temperaturas son adecuadas y el equipo funciona con normalidad, no siempre es necesario reemplazar el compuesto térmico.</p>
            </details>

            <details>
                <summary>¿Se puede utilizar cualquier tipo de pasta térmica?</summary>
                <p>Es recomendable utilizar un compuesto diseñado para procesadores y comprobar su compatibilidad con el sistema de refrigeración.</p>
            </details>

            <details>
                <summary>¿Qué sucede si las temperaturas siguen siendo elevadas?</summary>
                <p>Puede existir otro problema relacionado con el disipador, los ventiladores, la circulación de aire o la instalación del sistema de refrigeración.</p>
            </details>
        </section>

        <section>
            <h2>Conclusión</h2>
            <p>Cambiar la pasta térmica es una tarea de mantenimiento que ayuda a conservar una transferencia de calor adecuada entre el procesador y el disipador. Para realizarla correctamente es necesario utilizar materiales apropiados, seguir un procedimiento cuidadoso y respetar las indicaciones del fabricante.</p>

            <p>Finalmente, comprobar las temperaturas y el funcionamiento del equipo permite identificar posibles problemas después del mantenimiento y mantener la computadora en condiciones adecuadas.</p>
        </section>

    </div>
</div>
</main>

@endsection
