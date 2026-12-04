<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SearchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\LoginHistory;

class PageController extends Controller
{

    public function login()
    {
        if (Auth::check()) {
            return redirect('/inicio');
        }

        return view('login');
    }

    public function registro()
    {
        if (Auth::check()) {
            return redirect('/inicio');
        }

        return view('registro');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Introduce un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario = User::create([
            'name' => trim($datos['nombre']),
            'email' => Str::lower(trim($datos['email'])),
            'password' => Hash::make($datos['password']),
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        session([
            'usuario' => [
                'nombre' => $usuario->name,
                'email' => $usuario->email,
            ],
        ]);

        return redirect('/inicio')
            ->with('success', 'Tu cuenta fue creada correctamente. ¡Bienvenido a TechFix Pro!');
    }

    public function autenticar(Request $request)
{
    $credenciales = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $credenciales['email'] = strtolower(trim($credenciales['email']));

    if (Auth::attempt($credenciales)) {

        $request->session()->regenerate();

        $usuario = Auth::user();

        LoginHistory::create([
            'user_id' => $usuario->id,
            'user_name' => $usuario->name,
            'email' => $usuario->email,
        ]);

        session(['usuario' => [
            'nombre' => $usuario->name,
            'email' => $usuario->email,
        ]]);

        if ($usuario->email === env('ADMIN_EMAIL')) {
            return redirect()->route('admin.panel');
        }

        return redirect('/inicio');
    }

    return back()
        ->withErrors(['email' => 'El correo o la contraseña son incorrectos.'])
        ->onlyInput('email');
}

    public function cerrarSesion(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login')
        ->with('success', 'Has cerrado sesión correctamente.');
}


    public function index()
    {
        return view('index');
    }

    public function acerca()
    {
        return view('acerca');
    }

    public function contacto()
    {
        return view('contacto');
    }


    public function instalarWindows()
    {
        return view('instalar-windows');
    }

    public function windowsPaso1()
    {
        return view('windows-paso1');
    }

    public function windowsPaso2()
    {
        return view('windows-paso2');
    }

    public function windowsPaso3()
    {
        return view('windows-paso3');
    }

    public function windowsPaso4()
    {
        return view('windows-paso4');
    }


    public function mantenimiento()
    {
        return view('mantenimiento');
    }

    public function limpiezaHardware()
    {
        return view('limpieza-hardware');
    }

    public function actualizaciones()
    {
        return view('actualizaciones');
    }

    public function limpiezaDisco()
    {
        return view('limpieza-disco');
    }


    public function pastaTermica()
    {
        return view('pasta-termica');
    }

    public function pastaHerramientas()
    {
        return view('pasta-herramientas');
    }

    public function pastaPasos()
    {
        return view('pasta-pasos');
    }


    public function cambiarRam()
    {
        return view('cambiar-ram');
    }

    public function cambiarHdd()
    {
        return view('cambiar-hdd');
    }

    public function cambiarSsd()
    {
        return view('cambiar-ssd');
    }

    public function cambiarBateria()
    {
        return view('cambiar-bateria');
    }

    public function repararTeclado()
    {
        return view('reparar-teclado');
    }

    public function repararPantalla()
    {
        return view('reparar-pantalla');
    }

    public function fuentePoder()
    {
        return view('fuente-poder');
    }

    public function placaMadre()
    {
        return view('placa-madre');
    }

    public function actualizarCpu()
    {
        return view('actualizar-cpu');
    }

    public function instalarGpu()
    {
        return view('instalar-gpu');
    }


    public function diagnostico()
    {
        return view('diagnostico');
    }

    public function pantallaAzul()
    {
        return view('pantalla-azul');
    }

    public function sobrecalentamiento()
    {
        return view('sobrecalentamiento');
    }

    public function pcLenta()
    {
        return view('pc-lenta');
    }

    public function noEnciende()
    {
        return view('no-enciende');
    }


    public function herramientas()
    {
        return view('herramientas');
    }

    public function galeriaHerramientas()
    {
        return view('galeria-herramientas');
    }

    public function softwareUtil()
    {
        return view('software-util');
    }


    public function faq()
    {
        return view('faq');
    }

    public function blog()
    {
        return view('blog');
    }

    public function articuloSsd()
    {
        return view('articulo-ssd');
    }

    public function articuloLaptop()
    {
        return view('articulo-laptop');
    }

    public function galeria()
    {
        return view('galeria');
    }

    public function videos()
    {
        return view('videos');
    }


    public function buscar()
    {
        return view('buscar');
    }

    public function resultados(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:1|max:100',
        ], [
            'q.required' => 'Escribe algo para comenzar tu búsqueda.',
            'q.max' => 'La búsqueda no puede superar los 100 caracteres.',
        ]);

        $q = trim($request->input('q'));

        

        $catalogo = [
            [
                'titulo' => 'Instalación de Windows',
                'descripcion' => 'Guía para instalar y configurar Windows.',
                'categoria' => 'Software',
                'url' => '/instalar-windows',
                'palabras' => 'windows sistema operativo instalacion formatear configurar',
            ],
            [
                'titulo' => 'Paso 1: Preparación',
                'descripcion' => 'Preparación del equipo antes de instalar Windows.',
                'categoria' => 'Windows',
                'url' => '/windows-paso1',
                'palabras' => 'preparacion requisitos instalacion windows',
            ],
            [
                'titulo' => 'Paso 2: Configuración',
                'descripcion' => 'Configuración previa del proceso de instalación.',
                'categoria' => 'Windows',
                'url' => '/windows-paso2',
                'palabras' => 'configuracion windows instalacion',
            ],
            [
                'titulo' => 'Paso 3: Instalación',
                'descripcion' => 'Proceso de instalación del sistema operativo.',
                'categoria' => 'Windows',
                'url' => '/windows-paso3',
                'palabras' => 'instalar windows sistema operativo',
            ],
            [
                'titulo' => 'Paso 4: Configuración final',
                'descripcion' => 'Últimos ajustes después de instalar Windows.',
                'categoria' => 'Windows',
                'url' => '/windows-paso4',
                'palabras' => 'configuracion final windows controladores',
            ],
            [
                'titulo' => 'Mantenimiento de computadoras',
                'descripcion' => 'Recomendaciones de mantenimiento preventivo.',
                'categoria' => 'Mantenimiento',
                'url' => '/mantenimiento',
                'palabras' => 'mantenimiento preventivo computadora pc limpieza',
            ],
            [
                'titulo' => 'Limpieza de hardware',
                'descripcion' => 'Información sobre limpieza física de componentes.',
                'categoria' => 'Hardware',
                'url' => '/limpieza-hardware',
                'palabras' => 'limpieza polvo ventiladores hardware componentes',
            ],
            [
                'titulo' => 'Actualizaciones',
                'descripcion' => 'Información sobre actualizaciones del equipo.',
                'categoria' => 'Software',
                'url' => '/actualizaciones',
                'palabras' => 'actualizaciones drivers controladores windows software',
            ],
            [
                'titulo' => 'Limpieza de disco',
                'descripcion' => 'Opciones para liberar espacio de almacenamiento.',
                'categoria' => 'Mantenimiento',
                'url' => '/limpieza-disco',
                'palabras' => 'disco espacio almacenamiento archivos limpieza',
            ],
            [
                'titulo' => 'Pasta térmica',
                'descripcion' => 'Información sobre pasta térmica y refrigeración.',
                'categoria' => 'Refrigeración',
                'url' => '/pasta-termica',
                'palabras' => 'pasta termica procesador cpu temperatura calor',
            ],
            [
                'titulo' => 'Herramientas para pasta térmica',
                'descripcion' => 'Materiales y herramientas relacionadas con el procedimiento.',
                'categoria' => 'Herramientas',
                'url' => '/pasta-herramientas',
                'palabras' => 'herramientas pasta termica materiales',
            ],
            [
                'titulo' => 'Pasos de aplicación de pasta térmica',
                'descripcion' => 'Guía de los pasos generales del procedimiento.',
                'categoria' => 'Refrigeración',
                'url' => '/pasta-pasos',
                'palabras' => 'pasos aplicar pasta termica procesador',
            ],
            [
                'titulo' => 'Cambiar memoria RAM',
                'descripcion' => 'Información sobre memoria RAM y actualización.',
                'categoria' => 'Hardware',
                'url' => '/cambiar-ram',
                'palabras' => 'ram memoria ampliar actualizar',
            ],
            [
                'titulo' => 'Cambiar disco duro HDD',
                'descripcion' => 'Información sobre discos duros tradicionales.',
                'categoria' => 'Almacenamiento',
                'url' => '/cambiar-hdd',
                'palabras' => 'hdd disco duro almacenamiento cambiar',
            ],
            [
                'titulo' => 'Instalar o cambiar SSD',
                'descripcion' => 'Información sobre unidades de estado sólido.',
                'categoria' => 'Almacenamiento',
                'url' => '/cambiar-ssd',
                'palabras' => 'ssd disco almacenamiento velocidad unidad estado solido',
            ],
            [
                'titulo' => 'Cambiar batería',
                'descripcion' => 'Información sobre baterías de computadoras portátiles.',
                'categoria' => 'Hardware',
                'url' => '/cambiar-bateria',
                'palabras' => 'bateria laptop portatil energia',
            ],
            [
                'titulo' => 'Reparación de teclado',
                'descripcion' => 'Diagnóstico de problemas relacionados con el teclado.',
                'categoria' => 'Periféricos',
                'url' => '/reparar-teclado',
                'palabras' => 'teclado teclas laptop perifericos reparar',
            ],
            [
                'titulo' => 'Reparación de pantalla',
                'descripcion' => 'Información sobre problemas de pantalla.',
                'categoria' => 'Hardware',
                'url' => '/reparar-pantalla',
                'palabras' => 'pantalla monitor display imagen laptop',
            ],
            [
                'titulo' => 'Fuente de poder',
                'descripcion' => 'Información sobre la fuente de alimentación.',
                'categoria' => 'Hardware',
                'url' => '/fuente-poder',
                'palabras' => 'fuente poder alimentacion energia pc',
            ],
            [
                'titulo' => 'Placa madre',
                'descripcion' => 'Información sobre la tarjeta principal del equipo.',
                'categoria' => 'Hardware',
                'url' => '/placa-madre',
                'palabras' => 'placa madre motherboard tarjeta principal',
            ],
            [
                'titulo' => 'Actualizar procesador CPU',
                'descripcion' => 'Información sobre procesadores y compatibilidad.',
                'categoria' => 'Hardware',
                'url' => '/actualizar-cpu',
                'palabras' => 'cpu procesador actualizar rendimiento',
            ],
            [
                'titulo' => 'Instalar tarjeta gráfica GPU',
                'descripcion' => 'Información sobre tarjetas gráficas.',
                'categoria' => 'Hardware',
                'url' => '/instalar-gpu',
                'palabras' => 'gpu tarjeta grafica video instalar',
            ],
            [
                'titulo' => 'Diagnóstico de computadoras',
                'descripcion' => 'Identificación de fallas y problemas comunes.',
                'categoria' => 'Diagnóstico',
                'url' => '/diagnostico',
                'palabras' => 'diagnostico fallas errores problemas computadora',
            ],
            [
                'titulo' => 'Pantalla azul de Windows',
                'descripcion' => 'Información para identificar errores del sistema.',
                'categoria' => 'Diagnóstico',
                'url' => '/pantalla-azul',
                'palabras' => 'pantalla azul bsod error windows bloqueo',
            ],
            [
                'titulo' => 'Sobrecalentamiento',
                'descripcion' => 'Posibles causas de temperaturas elevadas.',
                'categoria' => 'Diagnóstico',
                'url' => '/sobrecalentamiento',
                'palabras' => 'sobrecalentamiento temperatura calor ventilador cpu',
            ],
            [
                'titulo' => 'Computadora lenta',
                'descripcion' => 'Problemas de rendimiento y lentitud.',
                'categoria' => 'Diagnóstico',
                'url' => '/pc-lenta',
                'palabras' => 'pc lenta computadora rendimiento velocidad',
            ],
            [
                'titulo' => 'La computadora no enciende',
                'descripcion' => 'Información sobre problemas de encendido.',
                'categoria' => 'Diagnóstico',
                'url' => '/no-enciende',
                'palabras' => 'no enciende computadora encendido energia arranque',
            ],
            [
                'titulo' => 'Lista de herramientas',
                'descripcion' => 'Herramientas utilizadas para reparar computadoras.',
                'categoria' => 'Herramientas',
                'url' => '/herramientas',
                'palabras' => 'herramientas taller reparacion computadora',
            ],
            [
                'titulo' => 'Galería de herramientas',
                'descripcion' => 'Galería de herramientas de soporte técnico.',
                'categoria' => 'Herramientas',
                'url' => '/galeria-herramientas',
                'palabras' => 'galeria herramientas imagenes taller',
            ],
            [
                'titulo' => 'Software útil',
                'descripcion' => 'Programas de utilidad para mantenimiento y diagnóstico.',
                'categoria' => 'Software',
                'url' => '/software-util',
                'palabras' => 'software programas aplicaciones utilidades diagnostico',
            ],
            [
                'titulo' => 'Preguntas frecuentes',
                'descripcion' => 'Respuestas a dudas comunes sobre soporte técnico.',
                'categoria' => 'Ayuda',
                'url' => '/faq',
                'palabras' => 'preguntas frecuentes dudas ayuda faq',
            ],
            [
                'titulo' => 'Blog de tecnología',
                'descripcion' => 'Artículos y publicaciones sobre computación.',
                'categoria' => 'Blog',
                'url' => '/blog',
                'palabras' => 'blog articulos tecnologia computacion noticias',
            ],
            [
                'titulo' => 'Artículo sobre SSD',
                'descripcion' => 'Información sobre unidades SSD y almacenamiento.',
                'categoria' => 'Blog',
                'url' => '/articulo-ssd',
                'palabras' => 'articulo ssd almacenamiento disco velocidad',
            ],
            [
                'titulo' => 'Artículo sobre laptops',
                'descripcion' => 'Información y recomendaciones para computadoras portátiles.',
                'categoria' => 'Blog',
                'url' => '/articulo-laptop',
                'palabras' => 'articulo laptop computadora portatil',
            ],
            [
                'titulo' => 'Galería',
                'descripcion' => 'Contenido visual del sitio.',
                'categoria' => 'Multimedia',
                'url' => '/galeria',
                'palabras' => 'galeria imagenes fotografias',
            ],
            [
                'titulo' => 'Videos',
                'descripcion' => 'Material audiovisual y tutoriales.',
                'categoria' => 'Multimedia',
                'url' => '/videos',
                'palabras' => 'videos tutoriales multimedia',
            ],
        ];

        $normalizar = function ($texto) {
            return Str::ascii(Str::lower($texto));
        };

        $terminos = preg_split('/\s+/', trim($normalizar($q)));

        $resultados = collect($catalogo)
            ->map(function ($item) use ($terminos, $normalizar) {
                $texto = $normalizar(
                    $item['titulo'] . ' ' .
                    $item['descripcion'] . ' ' .
                    $item['categoria'] . ' ' .
                    $item['palabras']
                );

                $coincidencias = 0;

                foreach ($terminos as $termino) {
                    if ($termino !== '' && Str::contains($texto, $termino)) {
                        $coincidencias++;
                    }
                }

                $item['relevancia'] = $coincidencias;

                return $item;
            })
            ->filter(function ($item) {
                return $item['relevancia'] > 0;
            })
            ->sortByDesc('relevancia')
            ->values();

        SearchHistory::create([
            'user_id' => Auth::id(),
            'search_term' => $q,
            'results_count' => $resultados->count(),
        ]);

        return view('resultados', compact('q', 'resultados'));
    }


    public function perfil()
    {
        return view('perfil');
    }

    public function panel()
    {
        return view('panel');
    }

    public function solicitudServicio()
    {
        return view('solicitud-servicio');
    }

    public function cita()
    {
        return view('cita');
    }

    public function resenas()
    {
        return view('resenas');
    }


    public function privacidad()
    {
        return view('privacidad');
    }

    public function terminos()
    {
        return view('terminos');
    }
}
