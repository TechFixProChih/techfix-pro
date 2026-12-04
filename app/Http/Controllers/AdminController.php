<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SearchHistory;
use App\Models\ContactMessage;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
private function verificarAdministrador()
{
    abort_unless(
        Auth::check() &&
        Auth::user()->email === env('ADMIN_EMAIL'),
        403,
        'No tienes permiso para acceder a esta sección.'
    );
}

    public function historialBusquedas()
    {
        $this->verificarAdministrador();

        $historial = SearchHistory::with('user')
            ->latest()
            ->paginate(15);

        return view('historial-busquedas', compact('historial'));
    }

    public function mensajesContacto()
    {
        $this->verificarAdministrador();

        $mensajes = ContactMessage::latest()->paginate(15);

        return view('mensajes-contacto', compact('mensajes'));
    }

    public function registrosIniciosSesion()
    {
        $this->verificarAdministrador();

        $usuarios = User::latest()->paginate(15);
        $iniciosSesion = LoginHistory::latest()->paginate(15);

        return view('registros-inicios-sesion', compact('usuarios', 'iniciosSesion'));
    }
}
