<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SearchHistoryController;
use App\Http\Controllers\AdminController;



Route::get('/', [PageController::class, 'index'])->name('inicio');

Route::get('/inicio', [PageController::class, 'index'])->name('inicio.panel');

Route::get('/acerca', [PageController::class, 'acerca'])->name('acerca');

Route::get('/contacto', [PageController::class, 'contacto'])->name('contacto');



Route::middleware('guest')->group(function () {

    Route::get('/login', [PageController::class, 'login'])
        ->name('login');

    Route::post('/login', [PageController::class, 'autenticar'])
        ->name('login.autenticar');

    Route::get('/registro', [PageController::class, 'registro'])
        ->name('registro');

    Route::post('/registro', [PageController::class, 'registrar'])
        ->name('registro.guardar');

});

Route::post('/logout', [PageController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');


Route::get('/instalar-windows', [PageController::class, 'instalarWindows'])
    ->name('windows');

Route::get('/windows-paso1', [PageController::class, 'windowsPaso1'])
    ->name('windows.paso1');

Route::get('/windows-paso2', [PageController::class, 'windowsPaso2'])
    ->name('windows.paso2');

Route::get('/windows-paso3', [PageController::class, 'windowsPaso3'])
    ->name('windows.paso3');

Route::get('/windows-paso4', [PageController::class, 'windowsPaso4'])
    ->name('windows.paso4');


Route::get('/mantenimiento', [PageController::class, 'mantenimiento'])
    ->name('mantenimiento');

Route::get('/limpieza-hardware', [PageController::class, 'limpiezaHardware'])
    ->name('limpieza.hardware');

Route::get('/actualizaciones', [PageController::class, 'actualizaciones'])
    ->name('actualizaciones');

Route::get('/limpieza-disco', [PageController::class, 'limpiezaDisco'])
    ->name('limpieza.disco');


Route::get('/pasta-termica', [PageController::class, 'pastaTermica'])
    ->name('pasta.termica');

Route::get('/pasta-herramientas', [PageController::class, 'pastaHerramientas'])
    ->name('pasta.herramientas');

Route::get('/pasta-pasos', [PageController::class, 'pastaPasos'])
    ->name('pasta.pasos');


Route::get('/cambiar-ram', [PageController::class, 'cambiarRam'])
    ->name('hardware.ram');

Route::get('/cambiar-hdd', [PageController::class, 'cambiarHdd'])
    ->name('hardware.hdd');

Route::get('/cambiar-ssd', [PageController::class, 'cambiarSsd'])
    ->name('hardware.ssd');

Route::get('/cambiar-bateria', [PageController::class, 'cambiarBateria'])
    ->name('hardware.bateria');

Route::get('/reparar-teclado', [PageController::class, 'repararTeclado'])
    ->name('hardware.teclado');

Route::get('/reparar-pantalla', [PageController::class, 'repararPantalla'])
    ->name('hardware.pantalla');

Route::get('/fuente-poder', [PageController::class, 'fuentePoder'])
    ->name('hardware.fuente');

Route::get('/placa-madre', [PageController::class, 'placaMadre'])
    ->name('hardware.placa');

Route::get('/actualizar-cpu', [PageController::class, 'actualizarCpu'])
    ->name('hardware.cpu');

Route::get('/instalar-gpu', [PageController::class, 'instalarGpu'])
    ->name('hardware.gpu');


Route::get('/diagnostico', [PageController::class, 'diagnostico'])
    ->name('diagnostico');

Route::get('/pantalla-azul', [PageController::class, 'pantallaAzul'])
    ->name('diagnostico.pantalla-azul');

Route::get('/sobrecalentamiento', [PageController::class, 'sobrecalentamiento'])
    ->name('diagnostico.sobrecalentamiento');

Route::get('/pc-lenta', [PageController::class, 'pcLenta'])
    ->name('diagnostico.pc-lenta');

Route::get('/no-enciende', [PageController::class, 'noEnciende'])
    ->name('diagnostico.no-enciende');



Route::get('/herramientas', [PageController::class, 'herramientas'])
    ->name('herramientas');

Route::get('/galeria-herramientas', [PageController::class, 'galeriaHerramientas'])
    ->name('herramientas.galeria');

Route::get('/software-util', [PageController::class, 'softwareUtil'])
    ->name('software');


Route::get('/faq', [PageController::class, 'faq'])
    ->name('faq');

Route::get('/blog', [PageController::class, 'blog'])
    ->name('blog');

Route::get('/articulo-ssd', [PageController::class, 'articuloSsd'])
    ->name('blog.ssd');

Route::get('/articulo-laptop', [PageController::class, 'articuloLaptop'])
    ->name('blog.laptop');

Route::get('/galeria', [PageController::class, 'galeria'])
    ->name('galeria');

Route::get('/videos', [PageController::class, 'videos'])
    ->name('videos');



Route::get('/buscar', [PageController::class, 'buscar'])
    ->name('buscar');

Route::get('/resultados', [PageController::class, 'resultados'])
    ->name('resultados');



Route::post('/contacto', [ContactController::class, 'store'])
    ->name('contacto.store');



Route::middleware('auth')->group(function () {

    Route::get('/perfil', [PageController::class, 'perfil'])
        ->name('perfil');

    Route::get('/panel', [PageController::class, 'panel'])
        ->name('panel');

    Route::get('/solicitud-servicio', [PageController::class, 'solicitudServicio'])
        ->name('solicitud.servicio');

    Route::get('/cita', [PageController::class, 'cita'])
        ->name('cita');

    Route::get('/resenas', [PageController::class, 'resenas'])
        ->name('resenas');


    Route::get('/historial-busquedas', [SearchHistoryController::class, 'index'])
        ->name('historial.index');

    Route::delete('/historial-busquedas/{id}', [SearchHistoryController::class, 'destroy'])
        ->name('historial.destroy');

});



Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/historial-busquedas', [AdminController::class, 'historialBusquedas'])
        ->name('historial');

    Route::get('/mensajes-contacto', [AdminController::class, 'mensajesContacto'])
        ->name('mensajes');

    Route::get('/registros-inicios-sesion', [AdminController::class, 'registrosIniciosSesion'])
        ->name('actividad');
    
    Route::get('/', [AdminController::class, 'registrosIniciosSesion'])
    ->name('panel');

});



Route::get('/privacidad', [PageController::class, 'privacidad'])
    ->name('privacidad');

Route::get('/terminos', [PageController::class, 'terminos'])
    ->name('terminos');
