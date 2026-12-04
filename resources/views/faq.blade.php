
@extends('layouts.app')

@section('title', 'Preguntas Frecuentes')
@section('meta_description', 'FAQ sobre reparación de computadoras')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Inicio</a> / <span>FAQ</span>
        </div>

        <header>
            <h1>Preguntas Frecuentes</h1>
            <p>Resuelve tus dudas sobre mantenimiento y reparación de computadoras.</p>
        </header>
    </div>
</div>

<main>
<div class="container" style="max-width:760px;">

    <section class="content-box">
        <h2>Centro de preguntas frecuentes</h2>
        <p>
            En esta sección encontrarás respuestas a algunas de las dudas
            más comunes relacionadas con el mantenimiento, actualización
            y reparación de equipos de cómputo.
        </p>

        <p>
            Consulta cada pregunta para conocer recomendaciones
            y obtener información útil sobre el cuidado de tu computadora.
        </p>
    </section>

    <section class="faq-section">
        <h2>Mantenimiento y refrigeración</h2>
        <p>
            Información sobre el cuidado de los componentes internos
            y el mantenimiento térmico de los equipos.
        </p>

        <details open>
            <summary>¿Cada cuánto debo cambiar la pasta térmica?</summary>
            <p>En uso normal, cada 2 o 3 años. Si usas el equipo para gaming o renderizado, puede ser necesario hacerlo antes. También conviene cambiarla siempre que se desmonte el disipador.</p>
        </details>

        <details>
            <summary>¿Qué pasta térmica recomiendan?</summary>
            <p>Arctic MX-4, Noctua NT-H1 y Thermal Grizzly Kryonaut son opciones muy populares y confiables tanto para principiantes como para usuarios avanzados.</p>
        </details>

        <details>
            <summary>¿Por qué mi computadora se calienta demasiado?</summary>
            <p>
                Puede deberse a la acumulación de polvo, ventiladores
                obstruidos, problemas de refrigeración o una circulación
                de aire insuficiente dentro del equipo.
            </p>
        </details>
    </section>

    <section class="faq-section">
        <h2>Sistemas operativos y software</h2>
        <p>
            Respuestas relacionadas con la instalación de programas
            y el funcionamiento de los sistemas operativos.
        </p>

        <details>
            <summary>¿Puedo instalar Windows sin perder mis archivos?</summary>
            <p>Sí, eligiendo la opción de «Actualizar» o «Conservar archivos personales». Aun así, siempre es altamente recomendable hacer una copia de seguridad completa antes.</p>
        </details>

        <details>
            <summary>¿Por qué mi computadora está demasiado lenta?</summary>
            <p>
                Algunas causas comunes son la falta de espacio,
                demasiados programas ejecutándose al inicio,
                memoria RAM insuficiente o problemas en el almacenamiento.
            </p>
        </details>

        <details>
            <summary>¿Es recomendable actualizar Windows?</summary>
            <p>
                Sí, las actualizaciones pueden incluir mejoras de seguridad,
                correcciones de errores y compatibilidad con diferentes
                dispositivos.
            </p>
        </details>
    </section>

    <section class="faq-section">
        <h2>Hardware y componentes</h2>
        <p>
            Conoce algunas recomendaciones sobre las piezas
            que forman parte de una computadora.
        </p>

        <details>
            <summary>¿Es difícil cambiar la RAM de una laptop?</summary>
            <p>Depende del modelo. En muchos equipos hay una tapa de acceso inferior. En ultrabooks modernos a veces la RAM va soldada y no se puede cambiar.</p>
        </details>

        <details>
            <summary>¿Es recomendable cambiar un disco duro por un SSD?</summary>
            <p>
                Sí, en equipos compatibles puede mejorar considerablemente
                los tiempos de arranque y la velocidad de apertura
                de programas.
            </p>
        </details>

        <details>
            <summary>¿Cómo puedo saber cuánta memoria RAM tiene mi PC?</summary>
            <p>
                Puedes consultar la información del sistema operativo
                desde el apartado de configuración o mediante
                el Administrador de tareas.
            </p>
        </details>
    </section>

    <section class="faq-section">
        <h2>Problemas y reparaciones</h2>
        <p>
            Algunas recomendaciones iniciales para identificar
            problemas comunes en equipos de cómputo.
        </p>

        <details>
            <summary>¿Qué hago si mi PC no enciende?</summary>
            <p>Prueba otro cable/cargador, otra toma de corriente, quita la batería (laptop) y prueba solo con corriente. Si no hay ningún LED ni ventilador, puede ser fuente, placa o botón de encendido.</p>
        </details>

        <details>
            <summary>¿Qué debo hacer si mi computadora se reinicia sola?</summary>
            <p>
                Puede existir un problema de temperatura, alimentación,
                memoria RAM o controladores. Es recomendable realizar
                un diagnóstico antes de reemplazar componentes.
            </p>
        </details>

        <details>
            <summary>¿Cuándo debo acudir con un técnico?</summary>
            <p>
                Cuando el equipo presenta fallas persistentes,
                daños físicos o problemas que requieren herramientas
                y conocimientos especializados.
            </p>
        </details>
    </section>

    <section class="content-box">
        <h2>Consejos para cuidar tu computadora</h2>

        <p>
            Un mantenimiento adecuado ayuda a conservar el funcionamiento
            de los componentes y prolongar la vida útil del equipo.
        </p>

        <ul>
            <li>Mantén limpios los ventiladores y las entradas de aire.</li>
            <li>Evita utilizar la computadora sobre superficies que bloqueen la ventilación.</li>
            <li>Realiza copias de seguridad periódicamente.</li>
            <li>Mantén actualizado el sistema operativo.</li>
            <li>Utiliza programas de seguridad confiables.</li>
            <li>Evita instalar aplicaciones de fuentes desconocidas.</li>
        </ul>

        <aside class="alert alert-info">
            <span class="alert-icon">ℹ️</span>
            <div>
                <strong>Recomendación:</strong>
                <p>
                    Si tienes dudas sobre el estado de tu equipo,
                    solicita un diagnóstico para identificar
                    correctamente cualquier problema.
                </p>
            </div>
        </aside>
    </section>

    <section class="content-box">
        <h2>¿Necesitas más información?</h2>

        <p>
            Si tu pregunta no aparece en esta sección, puedes comunicarte
            con nuestro equipo para recibir orientación sobre
            mantenimiento y reparación de computadoras.
        </p>

        <p>
            Estamos disponibles para atender consultas relacionadas
            con nuestros servicios técnicos.
        </p>

        <a href="/contacto" class="btn btn-primary">Contactar con soporte</a>
    </section>

    <footer class="content-footer">
        <p>TechFix Pro - Centro de preguntas frecuentes.</p>
        <p>Información y recomendaciones para el cuidado de tus equipos.</p>
    </footer>

</div>
</main>

@endsection
