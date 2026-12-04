
@extends('layouts.app')

@section('title', 'Herramientas para Pasta Térmica')
@section('meta_description', 'Guía profesional para cambiar la pasta térmica del procesador')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / Pasta Térmica / Herramientas para Pasta Térmica
        </div>
        <h1>Herramientas para Pasta Térmica</h1>
        <p>Procedimiento completo para mejorar las temperaturas de tu CPU</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <section>
            <h2>¿Qué es la pasta térmica y por qué se cambia?</h2>
            <p>La pasta térmica es el compuesto que mejora la transferencia de calor entre el procesador (CPU) y el disipador. Con el tiempo se seca, se agrieta y pierde efectividad, provocando temperaturas altas y reducción de rendimiento (thermal throttling).</p>

            <p>Su función principal es rellenar las pequeñas irregularidades que existen entre las superficies del procesador y el disipador. Esto permite mejorar el contacto térmico y facilitar la disipación del calor generado durante el funcionamiento de la computadora.</p>

            <figure>
                <img src="{{ asset('images/pasta-termica.jpg') }}" alt="Pasta térmica para procesador" loading="lazy">
                <figcaption>La pasta térmica ayuda a mantener una transferencia de calor adecuada entre el CPU y su sistema de refrigeración.</figcaption>
            </figure>
        </section>

        <section>
            <h3>Síntomas de pasta térmica degradada</h3>
            <ul>
                <li>Sobrecalentamiento frecuente incluso en tareas ligeras</li>
                <li>Apagados inesperados o reinicios</li>
                <li>Ventiladores girando a máxima velocidad constantemente</li>
                <li>Bajadas de rendimiento (CPU throttling)</li>
            </ul>

            <p>Estos síntomas también pueden estar relacionados con otros problemas, como acumulación de polvo, ventiladores defectuosos o una refrigeración insuficiente. Por eso es importante revisar el equipo antes de realizar cualquier mantenimiento.</p>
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

            <h3>Función de cada herramienta</h3>
            <table>
                <thead>
                    <tr>
                        <th>Herramienta</th>
                        <th>Función</th>
                        <th>Recomendación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pasta térmica</td>
                        <td>Mejorar la transferencia de calor.</td>
                        <td>Elegir un compuesto compatible con el equipo.</td>
                    </tr>
                    <tr>
                        <td>Alcohol isopropílico</td>
                        <td>Ayudar a retirar los residuos de pasta anterior.</td>
                        <td>Utilizarlo con el equipo completamente apagado.</td>
                    </tr>
                    <tr>
                        <td>Paño de microfibra</td>
                        <td>Limpiar las superficies del procesador y disipador.</td>
                        <td>Evitar materiales que desprendan fibras.</td>
                    </tr>
                    <tr>
                        <td>Destornilladores</td>
                        <td>Retirar y colocar los tornillos del disipador.</td>
                        <td>Utilizar el tamaño adecuado para cada tornillo.</td>
                    </tr>
                    <tr>
                        <td>Espátula plástica</td>
                        <td>Distribuir la pasta térmica cuando el fabricante lo indique.</td>
                        <td>No utilizar objetos metálicos.</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Proceso paso a paso</h2>
            <p>Antes de comenzar, comprueba que tienes todos los materiales necesarios y que conoces el procedimiento recomendado para tu modelo de computadora.</p>

            <ol class="steps">
                <li>Apagar y desconectar completamente la computadora (y quitar batería si es laptop)</li>
                <li>Abrir el equipo y localizar el disipador del procesador</li>
                <li>Retirar el disipador con cuidado (suelta los tornillos en forma de cruz)</li>
                <li>Limpiar toda la pasta vieja del CPU y de la base del disipador con alcohol</li>
                <li>Aplicar una cantidad pequeña de pasta nueva (tamaño de un grano de arroz o un guisante)</li>
                <li>Recolocar el disipador y apretar los tornillos en forma de cruz, de forma uniforme</li>
                <li>Reensamblar el equipo y verificar temperaturas con software (HWMonitor, Core Temp)</li>
            </ol>

            <aside>
                <h3>Importancia de una aplicación correcta</h3>
                <p>La cantidad de pasta térmica debe ser suficiente para cubrir las pequeñas irregularidades entre ambas superficies. Una aplicación excesiva no mejora necesariamente la refrigeración y puede generar residuos alrededor del procesador.</p>
            </aside>
        </section>

        <div class="alert alert-warning">
            <span class="alert-icon">⚠️</span>
            <div>
                <strong>Consejo clave:</strong> No apliques demasiada pasta. Una capa delgada y uniforme es suficiente. El exceso puede derramarse sobre la placa y causar problemas.
            </div>
        </div>

        <section>
            <h2>Comprobación después del mantenimiento</h2>
            <p>Una vez terminado el procedimiento, es importante comprobar que el sistema de refrigeración funciona correctamente y que las temperaturas se mantienen dentro de los valores adecuados para el procesador.</p>

            <h3>Aspectos que debes revisar</h3>
            <ul>
                <li>Que el disipador esté correctamente instalado.</li>
                <li>Que el ventilador del procesador esté conectado.</li>
                <li>Que no existan cables bloqueando el movimiento de los ventiladores.</li>
                <li>Que la computadora inicie con normalidad.</li>
                <li>Que las temperaturas sean estables durante el uso habitual.</li>
            </ul>

            <h3>Programas para revisar las temperaturas</h3>
            <div class="tool-list">
                <article>
                    <h4>HWMonitor</h4>
                    <p>Permite consultar las temperaturas y otros valores de funcionamiento de los componentes del equipo.</p>
                </article>

                <article>
                    <h4>Core Temp</h4>
                    <p>Permite consultar información relacionada con la temperatura de los núcleos del procesador.</p>
                </article>

                <article>
                    <h4>Administrador de tareas</h4>
                    <p>Ofrece información general sobre el uso del procesador y otros recursos del sistema.</p>
                </article>
            </div>
        </section>

        <section>
            <h2>Errores comunes al cambiar la pasta térmica</h2>
            <ul>
                <li>Aplicar una cantidad excesiva de compuesto térmico.</li>
                <li>Utilizar productos que no están diseñados para este propósito.</li>
                <li>Dejar residuos de pasta térmica anterior.</li>
                <li>Colocar incorrectamente el disipador.</li>
                <li>Olvidar conectar el ventilador del procesador.</li>
                <li>Manipular componentes sin tomar precauciones contra la electricidad estática.</li>
            </ul>

            <p>Evitar estos errores ayuda a conseguir un mantenimiento más seguro y una refrigeración adecuada.</p>
        </section>

        <section>
            <h2>Precauciones importantes</h2>
            <div class="alert alert-warning">
                <strong>Antes de manipular el equipo:</strong>
                <ul>
                    <li>Desconecta la computadora de la corriente eléctrica.</li>
                    <li>Trabaja sobre una superficie limpia, estable y seca.</li>
                    <li>Evita tocar directamente los contactos y componentes electrónicos.</li>
                    <li>No utilices líquidos de limpieza directamente sobre la placa madre.</li>
                    <li>Consulta el manual del fabricante antes de desmontar el sistema de refrigeración.</li>
                    <li>Si no tienes experiencia desmontando una laptop, solicita ayuda a un técnico.</li>
                </ul>
            </div>
        </section>

        <section>
            <h2>¿Cada cuánto se debe cambiar?</h2>
            <details open>
                <summary>¿Cada cuánto se debe cambiar?</summary>
                <p>En uso normal, cada 2 o 3 años. Si el equipo se usa para gaming o trabajo pesado, puede ser necesario hacerlo antes. También conviene cambiarla siempre que se retire el disipador.</p>
            </details>

            <h3>¿Es necesario cambiarla si la computadora funciona correctamente?</h3>
            <p>No necesariamente. El cambio debe considerar las temperaturas, el comportamiento del equipo y las recomendaciones del fabricante. No es obligatorio reemplazarla únicamente porque haya transcurrido cierto tiempo.</p>

            <h3>¿Todas las pastas térmicas son iguales?</h3>
            <p>No. Existen diferentes compuestos con características y propiedades térmicas distintas. Es recomendable elegir un producto de calidad y comprobar su compatibilidad con el sistema de refrigeración.</p>
        </section>

        <section>
            <h2>Conclusión</h2>
            <p>El mantenimiento de la pasta térmica es una tarea importante para conservar una refrigeración adecuada del procesador. Utilizar los materiales correctos, seguir un procedimiento cuidadoso y comprobar las temperaturas después del mantenimiento permite reducir problemas relacionados con el sobrecalentamiento.</p>
            <p>Si el equipo continúa presentando temperaturas elevadas después del cambio, es recomendable revisar otros elementos del sistema de refrigeración o acudir con un técnico especializado.</p>
        </section>

    </div>
</div>
</main>

@endsection
