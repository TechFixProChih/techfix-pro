
@extends('layouts.app')

@section('title', 'Limpieza de Hardware')
@section('meta_description', 'Guía de mantenimiento preventivo de computadoras')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> /
            <a href="/mantenimiento">Mantenimiento</a> /
            Limpieza de Hardware
        </div>
        <h1>Limpieza de Hardware</h1>
        <p>Extiende la vida útil de tu equipo con estas prácticas</p>
    </div>
</div>

<main>
<div class="container">
    <div class="content-box">

        <header>
            <h2>¿Por qué es importante?</h2>
            <p>El mantenimiento preventivo evita fallas graves, mejora el rendimiento y puede ahorrarte el costo de un equipo nuevo. Una limpieza y revisión cada 6 meses marca una gran diferencia.</p>
            <p>Con el paso del tiempo, el polvo y la suciedad pueden acumularse en los componentes internos de una computadora. Esto puede dificultar la circulación del aire y afectar el funcionamiento de los ventiladores.</p>
        </header>

        <figure style="margin:1.2rem 0;">
            <img src="https://images.pexels.com/photos/32973378/pexels-photo-32973378.jpeg" alt="Limpieza de PC" width="600" height="240" style="border-radius:10px;width:100%;height:auto;">
            <figcaption class="text-muted" style="font-size:0.85rem;margin-top:0.4rem;">Limpieza interna de un equipo de escritorio</figcaption>
        </figure>

        <section>
            <h2>Beneficios del mantenimiento preventivo</h2>
            <p>Una computadora limpia puede conservar un funcionamiento más estable. El mantenimiento también permite identificar problemas antes de que se conviertan en fallas importantes.</p>

            <ul>
                <li>Favorece la circulación del aire dentro del gabinete.</li>
                <li>Ayuda a mantener temperaturas adecuadas.</li>
                <li>Reduce la acumulación de polvo en los ventiladores.</li>
                <li>Permite detectar cables o conexiones en mal estado.</li>
                <li>Contribuye a prolongar la vida útil de los componentes.</li>
                <li>Mantiene una mejor presentación del equipo.</li>
            </ul>
        </section>

        <section>
            <h2>Materiales recomendados</h2>
            <p>Antes de realizar una limpieza, es conveniente preparar los materiales necesarios para trabajar de manera ordenada.</p>

            <ul>
                <li>Paño de microfibra limpio.</li>
                <li>Brocha suave y antiestática.</li>
                <li>Aire comprimido diseñado para equipos electrónicos.</li>
                <li>Alcohol isopropílico adecuado para electrónica.</li>
                <li>Guantes apropiados para manipular componentes, si se dispone de ellos.</li>
                <li>Recipiente para organizar tornillos y piezas pequeñas.</li>
            </ul>

            <aside>
                <h3>Importante</h3>
                <p>No utilices agua, productos de limpieza domésticos ni aspiradoras convencionales directamente sobre los componentes electrónicos. Evita también aplicar líquidos directamente sobre las piezas.</p>
            </aside>
        </section>

        <section>
            <h2>Preparación antes de limpiar</h2>
            <p>La seguridad es una parte fundamental del mantenimiento de hardware. Antes de comenzar, prepara el espacio de trabajo y asegúrate de que el equipo esté completamente apagado.</p>

            <ol>
                <li>Apaga completamente la computadora.</li>
                <li>Desconecta el cable de alimentación eléctrica.</li>
                <li>Desconecta los periféricos externos.</li>
                <li>Coloca el equipo sobre una superficie limpia, seca y estable.</li>
                <li>Organiza las herramientas que vas a utilizar.</li>
                <li>Consulta las recomendaciones del fabricante antes de manipular componentes internos.</li>
            </ol>
        </section>

        <section>
            <h2>Limpieza exterior de la computadora</h2>
            <p>La parte exterior también necesita atención, especialmente las zonas donde se acumula polvo debido a la ventilación.</p>

            <article>
                <h3>Limpieza del gabinete</h3>
                <p>Utiliza un paño de microfibra para retirar el polvo de las superficies externas. Presta atención a las rejillas de ventilación y a las zonas cercanas a los conectores.</p>
            </article>

            <article>
                <h3>Limpieza del teclado</h3>
                <p>Retira el polvo superficial con una brocha suave. Para las superficies externas, utiliza un paño ligeramente humedecido con un producto adecuado, sin permitir que la humedad entre entre las teclas.</p>
            </article>

            <article>
                <h3>Limpieza del monitor</h3>
                <p>Utiliza un paño de microfibra limpio y un producto específico para pantallas. No apliques líquidos directamente sobre el panel y evita utilizar materiales abrasivos.</p>
            </article>

            <article>
                <h3>Limpieza del ratón</h3>
                <p>Limpia la superficie exterior y la zona del sensor con materiales adecuados. Revisa que no haya suciedad acumulada alrededor de los botones.</p>
            </article>
        </section>

        <section>
            <h2>Limpieza interna del equipo</h2>
            <p>La limpieza interna permite retirar el polvo que se acumula dentro del gabinete. Esta actividad requiere precaución porque los componentes electrónicos pueden dañarse por electricidad estática o por una manipulación incorrecta.</p>

            <h3>Componentes que requieren atención</h3>

            <ul>
                <li><strong>Ventiladores:</strong> pueden acumular polvo que dificulta la circulación del aire.</li>
                <li><strong>Disipadores:</strong> sus aletas necesitan mantenerse libres de obstrucciones.</li>
                <li><strong>Filtros de polvo:</strong> conviene revisarlos y limpiarlos periódicamente.</li>
                <li><strong>Tarjeta gráfica:</strong> sus ventiladores y superficies pueden acumular partículas.</li>
                <li><strong>Placa base:</strong> debe mantenerse libre de polvo y residuos.</li>
                <li><strong>Memoria RAM:</strong> es importante evitar tocar sus contactos y manipularla innecesariamente.</li>
            </ul>

            <aside>
                <h3>Precaución con los componentes</h3>
                <p>No fuerces conectores, ventiladores ni piezas internas. Si no tienes experiencia manipulando hardware, solicita ayuda a una persona capacitada o a un técnico especializado.</p>
            </aside>
        </section>

        <section>
            <h2>Calendario recomendado</h2>
            <p>Este calendario sirve como referencia para organizar las tareas de mantenimiento. La frecuencia puede variar según el ambiente, el uso y las recomendaciones del fabricante.</p>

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
                            <td><span class="badge badge-orange">Media</span></td>
                        </tr>
                        <tr>
                            <td>Actualizaciones de Windows</td>
                            <td>Semanal</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                        <tr>
                            <td>Limpieza de disco / archivos temporales</td>
                            <td>Mensual</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                        <tr>
                            <td>Cambio de pasta térmica</td>
                            <td>Cada 2–3 años</td>
                            <td><span class="badge badge-orange">Alta</span></td>
                        </tr>
                        <tr>
                            <td>Revisión de temperaturas</td>
                            <td>Mensual</td>
                            <td><span class="badge badge-green">Fácil</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2>Señales de que tu computadora necesita mantenimiento</h2>
            <p>Existen algunos indicios que pueden indicar que el equipo necesita una revisión.</p>

            <ul>
                <li>Los ventiladores producen más ruido de lo habitual.</li>
                <li>El gabinete presenta acumulación visible de polvo.</li>
                <li>El equipo alcanza temperaturas elevadas durante tareas normales.</li>
                <li>Se presentan apagados inesperados o problemas de rendimiento.</li>
                <li>Las rejillas de ventilación se encuentran obstruidas.</li>
            </ul>

            <p>Estos síntomas no siempre se deben a la suciedad. Si continúan después de una revisión, puede ser necesario realizar un diagnóstico técnico.</p>
        </section>

        <section>
            <h2>Errores que debes evitar</h2>
            <p>Durante el mantenimiento es importante evitar prácticas que puedan provocar daños en el equipo.</p>

            <ul>
                <li>Limpiar la computadora mientras permanece conectada a la corriente.</li>
                <li>Utilizar paños ásperos o materiales que puedan rayar las superficies.</li>
                <li>Aplicar líquidos directamente sobre los componentes.</li>
                <li>Manipular conexiones sin conocer su funcionamiento.</li>
                <li>Utilizar herramientas inadecuadas para retirar piezas.</li>
                <li>Ignorar las indicaciones de seguridad del fabricante.</li>
            </ul>
        </section>

        <section>
            <h2>Recomendaciones para conservar tu equipo</h2>
            <p>Además de realizar limpiezas periódicas, puedes adoptar hábitos sencillos para mantener tu computadora en buenas condiciones.</p>

            <ol>
                <li>Coloca el gabinete en un lugar con buena ventilación.</li>
                <li>Evita colocar objetos frente a las entradas y salidas de aire.</li>
                <li>Mantén limpia la superficie donde utilizas el equipo.</li>
                <li>No consumas alimentos ni bebidas cerca de los componentes.</li>
                <li>Revisa periódicamente el estado de los cables.</li>
                <li>Registra las fechas de cada mantenimiento realizado.</li>
            </ol>
        </section>

        <section>
            <h2>Enlaces relacionados</h2>
            <ul>
                <li><a href="/limpieza-hardware">Limpieza de hardware</a></li>
                <li><a href="/actualizaciones">Actualizaciones de software</a></li>
                <li><a href="/limpieza-disco">Limpieza de disco</a></li>
                <li><a href="/pasta-termica">Cambio de pasta térmica</a></li>
            </ul>
        </section>

        <footer>
            <h2>Conclusión</h2>
            <p>El mantenimiento preventivo es una práctica importante para conservar una computadora en buenas condiciones. Una limpieza periódica, el uso de herramientas adecuadas y la revisión de los componentes ayudan a reducir problemas y prolongar la vida útil del equipo.</p>
            <p>Recuerda que la seguridad debe ser siempre la prioridad al realizar cualquier trabajo de mantenimiento.</p>
        </footer>

    </div>
</div>
</main>

@endsection
